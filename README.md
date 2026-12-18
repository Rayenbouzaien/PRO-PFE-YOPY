# YOPY — Growing Brighter Together

YOPY is a child-focused educational and digital-safety platform combining interactive learning games, parent-facing monitoring and dashboards, administration workflows, and deterministic analysis of game-behavior signals.

## Technology

- PHP
- JavaScript
- Bootstrap
- MySQL
- PHPUnit and Jest for automated tests
- Python-based supporting utilities and tests

The behavior-analysis direction is deterministic and rule-based. The project does not claim to use machine-learning models, large language models, or external AI APIs.

## Repository layout

- [`yopy-platform/`](yopy-platform/) — primary application, tests, configuration, database assets, games, and technical documentation.
- [Technical documentation](yopy-platform/docs/) — architecture, domain model, game architecture, database, security, workflows, and setup.
- [Tests](yopy-platform/tests/) — automated tests and security-testing material.
- [Additional admin area](yopy%20admin/) — retained pending architecture review.

## Getting started

Read the [setup guide](yopy-platform/docs/SETUP_GUIDE.md) and [test instructions](yopy-platform/QUICK_START_TESTS.md) before running the application.

The project uses PHP, MySQL, Composer, and Node.js/npm for its JavaScript test suite. Some supporting tests also use Python. Use a dedicated local development database; never point tests or penetration-testing tools at production data.

## Security and repository hygiene

- Never commit real `.env` files, passwords, API keys, session cookies, password-reset links, logs, local databases, or pentest output.
- Keep local pentest cookies in an ignored `cookies.txt` file; the tracked `cookies.example.txt` contains only a non-functional placeholder.
- Install dependencies from committed lockfiles rather than committing `vendor/` or `node_modules/`.
- Generated coverage reports and test logs are local artifacts and are excluded from version control.
- Report security issues privately through GitHub's repository security reporting feature where available. Do not publish exploitable details in public issues.

## Project status

YOPY is an evolving academic project. Documentation and implementation are being reconciled as part of an ongoing maintenance and security review. Verify current code and fresh test results rather than relying on historical coverage reports or older documentation snapshots.
