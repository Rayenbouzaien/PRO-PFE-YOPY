# SQL injection regression retest

This suite runs against a disposable MariaDB database and a local PHP built-in
server in GitHub Actions. It creates two synthetic parent accounts and one
child per parent; it never uses production data or credentials.

The test covers parent login and crafted-email rejection, parent-to-child data
isolation, literal SQL metacharacters in child names, crafted child IDs, date
filters, and a low-risk SQLMap pass against authenticated parent child,
analysis, and report endpoints (risk 1, level 1, single-threaded).

SQLMap output, session cookies, and the disposable test password are not
uploaded as artifacts. The runner masks the session cookie and prints only
sanitized findings.

Run the workflow manually from Actions -> SQL injection regression retest.
A monthly schedule is also enabled. The older pentest target files under
tests/pentests_by_arsalen are historical local-runner examples and are not
used by this CI retest.
