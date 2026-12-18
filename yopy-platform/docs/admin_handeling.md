# Administrator account setup

This branch does not ship a default administrator credential. Provision an
administrator manually using a unique password hash generated with PHP
`password_hash($password, PASSWORD_DEFAULT)`. Never commit plaintext passwords
or reusable hashes for known demo passwords.

The current application uses the CLI provisioning procedure documented in
`yopy-platform/docs/admin_handeling.md` on the main branch. The legacy
`yopy admin/` module is retained for reference and requires a separately
provisioned database admin record.
