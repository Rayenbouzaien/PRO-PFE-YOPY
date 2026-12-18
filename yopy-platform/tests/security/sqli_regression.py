#!/usr/bin/env python3
"""Authenticated SQL injection regression retest using synthetic data only."""

from __future__ import annotations

import html
import json
import os
import re
import subprocess
import sys
import tempfile
from pathlib import Path

import requests

BASE_URL = os.environ.get("YOPY_BASE_URL", "http://127.0.0.1:8080").rstrip("/")
PASSWORD = os.environ["YOPY_SQLI_TEST_PASSWORD"]
IDS_FILE = Path(os.environ["YOPY_SQLI_IDS_FILE"])
SQLMAP_PATH = Path(os.environ["SQLMAP_PATH"])
SQLMAP_OUTPUT = Path(tempfile.mkdtemp(prefix="yopy-sqlmap-"))

SQL_ERROR_MARKERS = (
    "sqlstate[", "pdoexception", "mysqli_sql_exception",
    "you have an error in your sql syntax", "warning: mysqli",
    "fatal error:", "unclosed quotation mark",
)


def fail(message: str) -> None:
    raise SystemExit(f"SQLi regression failure: {message}")


def assert_no_sql_error(response: requests.Response, label: str) -> None:
    body = response.text.lower()
    for marker in SQL_ERROR_MARKERS:
        if marker in body:
            fail(f"{label} exposed a database error marker: {marker}")
    if response.status_code >= 500:
        fail(f"{label} returned HTTP {response.status_code}")


def login(email: str) -> tuple[requests.Session, str]:
    session = requests.Session()
    page = session.get(f"{BASE_URL}/auth/login", timeout=15)
    if page.status_code != 200:
        fail(f"login page returned HTTP {page.status_code}")
    match = re.search(r'name="csrf_token"\s+value="([^"]+)"', page.text, re.I)
    if not match:
        fail("login page did not expose its expected CSRF form token")

    response = session.post(
        f"{BASE_URL}/auth/login",
        data={
            "csrf_token": html.unescape(match.group(1)),
            "email": email,
            "password": PASSWORD,
        },
        allow_redirects=False,
        timeout=15,
    )
    assert_no_sql_error(response, "parent login")
    location = response.headers.get("Location", "")
    if response.status_code not in (302, 303) or "modeChose.php" not in location:
        fail(f"synthetic parent account did not authenticate; redirect was {location!r}")

    cookie = session.cookies.get("PHPSESSID")
    if not cookie:
        fail("authenticated session cookie was not issued")
    print(f"::add-mask::{cookie}")
    return session, cookie


def get_children(session: requests.Session, label: str) -> list[dict]:
    response = session.get(f"{BASE_URL}/api/parent_children_api.php", timeout=15)
    assert_no_sql_error(response, label)
    if response.status_code != 200 or "application/json" not in response.headers.get("Content-Type", "").lower():
        fail(f"{label} did not return a successful JSON response")
    try:
        payload = response.json()
    except ValueError:
        fail(f"{label} did not return valid JSON")
    if payload.get("status") != "success":
        fail(f"{label} returned an unsuccessful API status")
    return payload.get("children", [])


def assert_json_endpoint(session: requests.Session, endpoint: str, params: dict[str, str]) -> None:
    response = session.get(f"{BASE_URL}/api/{endpoint}", params=params, timeout=20)
    assert_no_sql_error(response, endpoint)
    if response.status_code != 200 or "application/json" not in response.headers.get("Content-Type", "").lower():
        fail(f"{endpoint} did not return a successful JSON response")
    try:
        response.json()
    except ValueError:
        fail(f"{endpoint} did not return valid JSON")


def run_sqlmap(label: str, url: str, cookie: str, data: str | None = None, parameters: str | None = None) -> None:
    command = [
        sys.executable, str(SQLMAP_PATH), "-u", url,
        "--cookie", f"PHPSESSID={cookie}",
        "--batch", "--risk=1", "--level=1", "--threads=1",
        "--timeout=10", "--retries=0", "--time-sec=2",
        "--technique=BEUSTQ", "--flush-session", "--disable-coloring",
        "--output-dir", str(SQLMAP_OUTPUT),
    ]
    if data is not None:
        command.extend(["--data", data])
    if parameters:
        command.extend(["-p", parameters])

    result = subprocess.run(command, capture_output=True, text=True, timeout=240, check=False)
    output = ((result.stdout or "") + "\n" + (result.stderr or "")).replace(cookie, "[REDACTED_SESSION]")
    if result.returncode != 0:
        fail(f"SQLMap could not complete {label}; sanitized output tail:\n{output[-2500:]}")
    if re.search(
        r"(?:parameter|place)\s+['\"].+?['\"]\s+(?:is|appears to be)\s+vulnerable|"
        r"identified the following injection point",
        output,
        re.I | re.S,
    ):
        fail(f"SQLMap identified a possible injection in {label}; sanitized output tail:\n{output[-3500:]}")
    negative = (
        "does not appear to be injectable",
        "all tested parameters do not appear to be injectable",
        "not injectable",
        "not dynamic",
    )
    if not any(marker in output.lower() for marker in negative):
        fail(f"SQLMap result for {label} was inconclusive; sanitized output tail:\n{output[-2500:]}")
    print(f"SQLMap {label}: no injectable parameter identified at risk=1/level=1.")


def main() -> None:
    if not IDS_FILE.is_file():
        fail("synthetic test account IDs file was not created")
    accounts = json.loads(IDS_FILE.read_text(encoding="utf-8"))
    if len(accounts) != 2:
        fail("expected exactly two synthetic parent accounts")

    parent_a, parent_b = accounts
    session_a, cookie_a = login(parent_a["email"])
    session_b, _ = login(parent_b["email"])

    children_a = get_children(session_a, "parent A child list")
    children_b = get_children(session_b, "parent B child list")
    if [c.get("nickname") for c in children_a] != [parent_a["child_name"]]:
        fail("parent A could see unexpected child records")
    if [c.get("nickname") for c in children_b] != [parent_b["child_name"]]:
        fail("parent B could see unexpected child records")

    literal_payload = "Rayen' OR '1'='1 -- "
    response = session_a.post(
        f"{BASE_URL}/api/parent_children_api.php",
        data={"action": "update", "child_id": str(parent_a["child_id"]), "nickname": literal_payload},
        timeout=15,
    )
    assert_no_sql_error(response, "literal nickname update")
    if response.status_code != 200 or response.json().get("status") != "success":
        fail("literal nickname update did not complete safely")
    if not any(c.get("nickname") == literal_payload for c in get_children(session_a, "parent A post-update list")):
        fail("SQL metacharacters were not preserved as literal nickname data")

    response = session_a.post(
        f"{BASE_URL}/api/parent_children_api.php",
        data={
            "action": "update",
            "child_id": f"{parent_b['child_id']} OR 1=1",
            "nickname": "CROSS_PARENT_MODIFIED",
        },
        timeout=15,
    )
    assert_no_sql_error(response, "cross-parent child ID payload")
    children_b_after = get_children(session_b, "parent B isolation check")
    if not any(
        c.get("child_id") == parent_b["child_id"] and c.get("nickname") == parent_b["child_name"]
        for c in children_b_after
    ):
        fail("parent A's crafted child ID changed parent B's child")

    unauthenticated = requests.Session()
    login_page = unauthenticated.get(f"{BASE_URL}/auth/login", timeout=15)
    token = re.search(r'name="csrf_token"\s+value="([^"]+)"', login_page.text, re.I)
    if not token:
        fail("could not obtain CSRF token for the unauthenticated login test")
    bad_login = unauthenticated.post(
        f"{BASE_URL}/auth/login",
        data={
            "csrf_token": html.unescape(token.group(1)),
            "email": parent_a["email"] + "' OR '1'='1 --",
            "password": PASSWORD,
        },
        allow_redirects=False,
        timeout=15,
    )
    assert_no_sql_error(bad_login, "crafted login email")
    if "modeChose.php" in bad_login.headers.get("Location", ""):
        fail("crafted login email unexpectedly authenticated")
    protected = unauthenticated.get(f"{BASE_URL}/api/parent_children_api.php", timeout=15)
    if protected.status_code != 401:
        fail("crafted login email obtained an authenticated parent session")

    injection_date = "2026-01-01' OR '1'='1 --"
    assert_json_endpoint(session_a, "parent_analysis_api.php", {"start": injection_date, "end": "2026-12-31"})
    assert_json_endpoint(session_a, "parent_reports_api.php", {"start": injection_date, "end": "2026-12-31"})

    run_sqlmap(
        "parent_children_api POST",
        f"{BASE_URL}/api/parent_children_api.php",
        cookie_a,
        data=f"action=update&child_id={parent_a['child_id']}&nickname=SQLMAP_PROBE",
        parameters="child_id,nickname",
    )
    run_sqlmap(
        "parent_analysis_api GET",
        f"{BASE_URL}/api/parent_analysis_api.php?start=2026-01-01&end=2026-12-31",
        cookie_a,
        parameters="start,end",
    )
    run_sqlmap(
        "parent_reports_api GET",
        f"{BASE_URL}/api/parent_reports_api.php?start=2026-01-01&end=2026-12-31",
        cookie_a,
        parameters="start,end",
    )
    print(
        "SQLi regression retest passed: authentication, parent data isolation, literal SQL metacharacters, "
        "date filters, and three authenticated SQLMap targets."
    )


if __name__ == "__main__":
    main()
