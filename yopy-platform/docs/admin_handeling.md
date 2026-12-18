# Administrator account provisioning

YOPY does not ship a default administrator account or a public demo password.
The database schema intentionally creates no administrator user.

## Provision an administrator

Run the CLI-only provisioning script from the `yopy-platform` directory after
creating the database schema and configuring the database environment variables.

Required process environment variables:

- `YOPY_ADMIN_USERNAME`: 3–50 characters; letters, digits, underscore, dot or hyphen.
- `YOPY_ADMIN_EMAIL`: valid email address.
- `YOPY_ADMIN_PASSWORD`: unique password of at least 16 characters.

Then run:

```sh
php scripts/create_admin.php
```

The script refuses to run through a web request, uses a prepared statement,
and refuses to overwrite an existing account. It does not print or store the
password. Supply the values through a secure process environment or secret
manager; do not put them in source control or `.env.example`.

## Access

- Admin front controller: `/admin.php`
- Friendly route: `/admin` when Apache rewrite rules are enabled.

All administrator authentication is checked against a provisioned database
account with the `admin` role. There is no fallback credential.

## Security notes

- Use HTTPS in deployed environments and set `SESSION_COOKIE_SECURE=1`.
- Administrator sessions regenerate their session ID after authentication.
- Do not log password-reset URLs or tokens.
- The legacy `yopy admin/` module is retained for reference; it no longer
  accepts demo credentials and must use a separately provisioned admin record
  if that legacy schema is used.
