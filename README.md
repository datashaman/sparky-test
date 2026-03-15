# sparky-test

Test repository for [Sparky](https://github.com/datashaman/sparky) AI agent pipeline validation.

Contains four small applications across different languages, each with deliberate bugs and improvement opportunities for testing the full analysis → planning → execution pipeline.

## Projects

| Directory | Language | Tests | Purpose |
|-----------|----------|-------|---------|
| `php-app/` | PHP (Laravel-style) | Yes (PHPUnit) | Verify agent doesn't break existing tests |
| `node-app/` | TypeScript (Express) | No | Verify agent adds tests |
| `python-app/` | Python (Flask) | Yes (pytest) | Verify agent doesn't break existing tests |
| `go-app/` | Go (net/http) | No | Verify agent adds tests |

## Setup

Each project is independent. See individual directories for setup instructions.
