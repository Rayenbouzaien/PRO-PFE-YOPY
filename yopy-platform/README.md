# YOPY — Growing Brighter Together

This directory contains the primary YOPY application.

YOPY is a child-focused educational and digital-safety platform built around interactive learning games, parent-facing monitoring and dashboards, administration workflows, and deterministic analysis of game-behavior signals.

## Technology

- PHP
- JavaScript
- Bootstrap
- MySQL
- PHPUnit and Jest for automated tests
- Python for supporting utilities and tests

The current behavior-analysis approach is deterministic and rule-based. This project does not claim to use machine-learning models, large language models, or external AI APIs.

## Documentation

- [Setup guide](docs/SETUP_GUIDE.md)
- [Architecture](docs/architecture.md)
- [Domain model](docs/domain-model.md)
- [Game architecture](docs/game-architecture.md)
- [Database schema](docs/database-shema.md)
- [Security architecture](docs/security-architecture.md)
- [System workflows](docs/system-workflows.md)
- [Deployment](docs/deployment.md)
- [Quick test instructions](QUICK_START_TESTS.md)
- [Test runner documentation](TEST_RUNNER.md)

For the repository overview and security/repository-hygiene rules, see the [root README](../README.md).

## Development and testing

Use a dedicated local development environment and an isolated test database containing synthetic data. Never run integration or penetration tests against production systems or real child/user data.

Install PHP and JavaScript dependencies from the committed lockfiles. Do not commit `vendor/`, `node_modules/`, generated coverage, local logs, local databases, pentest output, real session cookies, or secrets. The repository-level `.gitignore` defines the shared exclusions.

YOPY is an evolving academic project. Verify current implementation and fresh test results rather than treating historical coverage reports or older documentation snapshots as current evidence.
