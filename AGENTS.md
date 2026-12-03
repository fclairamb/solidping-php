# AGENTS.md

Agent instructions for every coding agent. `CLAUDE.md` is a one-line `@AGENTS.md` stub: edit this file.

Official PHP SDK for SolidPing (`../solidping`), published on Packagist as `solidping/solidping`.
The design is fixed by fclairamb/solidping#1117 and by the issue of this repo that implements it:
read them before changing the public surface. `../solidping-python` went first: reuse its
generation pipeline, Makefile and CI layout where the language allows it.

## Rules

- Models and operations are generated from SolidPing's `openapi.yaml`, downloaded at the tag in
  `Makefile` (`SOLIDPING_VERSION`, bumped by Renovate). The client, resource attributes,
  pagination, retries and errors are a thin hand-written layer on top. Generated code is
  committed and never edited by hand: change the generator or its config, then regenerate.
- PHP 8.4 minimum. CI tests the minimum and the latest version.
- No Composer runtime dependency: the `curl` and `json` extensions only. Synchronous.
- Tests run against a real SolidPing server in test mode (the server image of `SOLIDPING_VERSION`),
  not a mock. The README quickstart runs unchanged in CI.
- Own semver, own changelog, release-please (`release-type: simple`). `composer.json` has no
  `version` field: Packagist reads the tags. PR titles are conventional commits.
- A SolidPing bump releases the SDK only when the generated code changes: release-please ignores
  commits that touch only `Makefile` (`exclude-paths`), and the generated headers carry no SolidPing
  version. Never put the server version in a generated file.

## Layout

- `src/Generated/` is generated from `openapi.yaml` by `tools/generate.php` (models, the operation
  table `Operations.php`, the PHPDoc shapes `Shapes.php`). Never edit it by hand: change the
  generator, then `make generate`. A regeneration without API change is an empty diff, and CI
  checks it.
- `src/` is the hand-written layer: `Client.php` (config, retries, errors, `request()`),
  `Resource/` (one class per resource, thin: they call an operation of the table and hydrate its
  model), `Pagination/Paginator.php`, `Exception/`, `Http/` (curl behind an internal `Transport`
  interface, so the retry tests can use a fake) and the `Model.php` base.
- `tests/`: PHPUnit. The server tests need a SolidPing in test mode; `RetryTest`, `PaginationTest`,
  `LoggingTest`, `UserAgentTest`, `ModelTest` and `ClientTest` use a fake transport.

## Commands

- `make generate`: download `openapi.yaml` at `SOLIDPING_VERSION` and regenerate.
- `make test-server` then `make test`: start the server image of `SOLIDPING_VERSION` in test mode
  (port 4000, `TEST_PORT=...` to change it) and run PHPUnit against it. `make test-server-stop`.
- `make lint`, `make stan`, `make check` (lint, PHPStan at level max, tests).
- There is no PHP or Composer to install: when `php` is not on `PATH`, the Makefile runs them
  through Docker (`php:8.4-cli`, `composer:2`), reaching the test server at `host.docker.internal`.

## Test server

Test mode seeds the org `test` and the user `test@test.com` / `test`. The seeded personal access
token has the value `test`, which the API rejects as a bearer (a PAT is `pat_...`): the tests
bootstrap (`tests/bootstrap.php`) logs in and creates a PAT when `SOLIDPING_TOKEN` is not set.
Test mode seeds data (a status page, incidents, checks): tests must not assume empty lists.
