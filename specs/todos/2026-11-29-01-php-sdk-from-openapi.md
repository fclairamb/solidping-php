---
model: sonnet
effort: high
pr: batch
automerge: false
---

# Build the first PHP SDK, generated from SolidPing's OpenAPI spec, with a thin hand-written client on top

GitHub Issue: https://github.com/fclairamb/solidping-php/issues/1

## Source

Florent filed #1 as the PHP part of fclairamb/solidping#1117 (the cross-language design). The
issue is the authoritative target: its four code samples must run unchanged, its rules (one
client object, one attribute per resource, typed results with `toArray()`, `list` hiding
pagination, one exception hierarchy, default retries and timeout, `request()` escape hatch,
forward compatibility, `User-Agent`, `SOLIDPING_LOG=debug`, no Composer runtime dependency,
synchronous) and its decisions (`curl` extension; first scope: checks, incidents, status pages,
maintenance windows, channels) are settled. Read the issue body in full before starting: this
spec maps the rules onto the repository and the API, it does not restate every one.

The Python SDK goes first: its spec is
`specs/todos/2026-11-29-01-python-sdk-from-openapi.md` on branch `feat/todos-2026-11-29` of
fclairamb/solidping-python (PR fclairamb/solidping-python#5, not implemented yet at the time of
writing). If it has been implemented by the time this spec runs, copy its `Makefile` targets,
`.github/workflows/ci.yml` layout, test-server setup and regeneration workflow, and keep the same
behaviour (retry policy, error mapping, pagination stop condition, `SOLIDPING_LOG`). If not,
follow this spec, which already aligns with it, and keep the shapes easy to mirror.

## Problem

The repository is only a bootstrap (`git log`: `chore: bootstrap the repository`): `LICENSE`,
`README.md` (target quickstart, "not published yet"), `AGENTS.md` (the rules),
`release-please-config.json` (`release-type: simple`, package `solidping/solidping`,
`initial-version: 0.1.0`), `.github/renovate.json` (regex custom manager on `Makefile`'s
`SOLIDPING_VERSION`, label `solidping-bump` on SolidPing bumps), `.github/workflows/pr-title.yml`
and `.github/workflows/release-please.yml` (no publish step: Packagist reads the tags), and a
`.gitignore` that already ignores `/vendor/`, `/composer.lock`, PHPUnit caches and
`/openapi.yaml` (so the downloaded spec lives at the repo root and is not committed). There is no
`composer.json`, no `Makefile`, no `src/`, no tests and no CI workflow.

API facts that shape the work (`server/internal/app/openapi/openapi.yaml` of fclairamb/solidping
at `v0.59.0`, OpenAPI `3.0.0`, 321 operations; line numbers at that tag):

- Resource paths: checks `:1765` (`listChecks`, query `status`, `labels`, `with`, `internal`,
  `sort`), `PUT /checks/{slug}` `:2049` (`upsertCheck`) and `GET/PATCH/DELETE /checks/{checkUid}`
  `:2087` (same template, different parameter names: the generator must not merge or reject
  them), run now `POST .../checks/{checkUid}/run-now` `:3035`; incidents `:4240` (`listIncidents`,
  query `state`, `kind`, `cursor`, `size`, `order`), incident `:4420`, actions
  `.../incidents/{uid}/ack` `:4500`, `unack` `:4528`, `snooze` `:4550`, `unsnooze` `:4584`,
  `resolve` `:4606`; channels `:5151`/`:5206`; status pages `:6819`/`:6867`; maintenance windows
  `:8307`/`:8365`; regions (the escape-hatch sample) `:8750`.
- Pagination is an opaque keyset cursor: pass `pagination.cursor` back verbatim. A page always
  returns a cursor, even the last one, so the iterator stops on an empty page, a page shorter than
  the requested size, or a cursor that does not move, never on a missing cursor alone.
- Error shape `Error`: `title`, `code` (an enum: `NOT_FOUND`, `VALIDATION_ERROR`,
  `CHECK_NOT_FOUND`...), `detail`, `fields` (for `VALIDATION_ERROR`). The client must not close
  that enum: an unknown code still maps by HTTP status.
- Test mode (`SP_RUN_MODE=test`) defaults to an in-memory SQLite database
  (`server/internal/config/config.go:2811`) and seeds test data
  (`server/test/testdata/testdata.go`): org `test`, user `test@test.com`, and a personal access
  token whose value is the literal `test` (`testPATValue`, `:295`). So CI needs no login step:
  `SOLIDPING_URL=http://localhost:4000 SOLIDPING_ORG=test SOLIDPING_TOKEN=test`. It also seeds a
  status page `test-status-page` and orgs `test2`/`test3`, so tests must not assume empty lists.
  Test mode also enables the demo mode; it does not turn the server read-only for the PAT.
  `SP_ENCRYPTION_MASTER_KEY` is optional (without it the server only warns at startup).
- Image: `ghcr.io/fclairamb/solidping:<version without v>` (`.github/workflows/ci.yml:1527`
  strips the `v`, metadata-action `type=semver,pattern={{version}}`), so `v0.59.0` is
  `ghcr.io/fclairamb/solidping:0.59.0`. It listens on `4000` (`Dockerfile`: `EXPOSE 4000`,
  `ENTRYPOINT ["/app/solidping", "serve"]`), health at `GET /api/mgmt/health`.
- There is no PHP or Composer on Florent's Mac: run them through Docker locally
  (`docker run --rm -v "$PWD":/app -w /app composer:2` / `php:8.4-cli`), and let the Makefile do it
  when `php` is not on `PATH`.

## Why a spec

- New public API surface designed from scratch (the whole package).
- Far beyond ~4 files / ~150 lines: generator, generated models, client layer, CI, tests,
  packaging.
- A design decision left to the implementer: the generator and how its output is wrapped
  (recommended answer below).

## Proposal

1. **`composer.json`.** `name: solidping/solidping`, `type: library`, `license: MIT`, no
   `version` field. `require`: `php >=8.4`, `ext-curl`, `ext-json`, nothing else.
   `require-dev`: `phpunit/phpunit`, `phpstan/phpstan`, `friendsofphp/php-cs-fixer` (or
   `squizlabs/php_codesniffer`, pick one), `symfony/yaml` (only for the generator). PSR-4
   `SolidPing\\` → `src/`, `SolidPing\\Tests\\` → `tests/` (autoload-dev). `config.sort-packages`.
   `scripts` for `test`, `lint`, `stan`. Must pass `composer validate --strict`.
2. **`Makefile`.** Exactly the issue's block, which the Renovate regex expects:
   ```make
   # renovate: datasource=github-releases depName=fclairamb/solidping
   SOLIDPING_VERSION = v0.59.0
   ```
   Targets: `generate` (download
   `https://raw.githubusercontent.com/fclairamb/solidping/$(SOLIDPING_VERSION)/server/internal/app/openapi/openapi.yaml`
   to `openapi.yaml`, run `php tools/generate.php openapi.yaml src/Generated`, then the code
   formatter on `src/Generated`), `lint`, `stan`, `test`, `test-server` (start
   `ghcr.io/fclairamb/solidping:$(SOLIDPING_VERSION:v%=%)` with `SP_RUN_MODE=test` on port 4000
   and wait for `/api/mgmt/health`), `test-server-stop`, `check` (all of them). A `PHP` variable
   falls back to the Docker image when `php` is missing.
3. **Generator** (`tools/generate.php`, dev only, see open question 1). It reads the OpenAPI file
   and writes into `src/Generated/`, every file starting with a "generated from openapi.yaml
   (SolidPing vX.Y.Z), do not edit" header:
   - `Model/<Schema>.php` for the schemas the five resources use (requests, responses, and their
     nested objects, transitively), not all of them. `final class` extending a hand-written
     `SolidPing\Model` base: public typed nullable properties with the API field names unchanged
     (camelCase stays camelCase), a PHPDoc on each, `fromArray(array $data): static` that
     hydrates nested models and lists of models, keeps unknown keys, and `toArray()` returning
     known plus unknown fields. Enums are `string` properties with the known values listed as
     class constants and in the PHPDoc, never a PHP `enum`, so `x-gopher` passes.
   - `Operations.php`: a table of the operations the resources use (operationId → method, path
     template, path parameter names, query parameter names, request schema, response schema), so
     the hand-written resources stay thin and a regeneration surfaces path changes.
   - PHPDoc array shapes (`@param array{name?: string, config?: array<string, mixed>, ...}
     $params`) for `create`, `update` and `list` arguments, generated from the request schemas and
     query parameters, emitted as `@phpstan-type` aliases in a generated `Shapes.php` class that
     the resources import with `@phpstan-import-type`.
   - Deterministic output (sorted, stable), so a regeneration without API change is an empty diff.
4. **Hand-written layer** in `src/`:
   - `Client.php`: `new Client(array $options = [])` with keys `url`, `org`, `token`, `timeout`
     (seconds, float, default 30), `max_retries` (default 2); env fallback `SOLIDPING_URL`
     (default `https://solidping.io`), `SOLIDPING_ORG`, `SOLIDPING_TOKEN`; a missing org or token
     throws `\InvalidArgumentException` at construction. `Authorization: Bearer <token>`,
     `Accept`/`Content-Type: application/json`, `User-Agent: solidping-php/<version>` (version
     from `Composer\InstalledVersions::getPrettyVersion('solidping/solidping')` when available,
     else a `Client::VERSION` constant kept by release-please through a
     `x-release-please-version` marker and `extra-files` in `release-please-config.json`;
     recommended: the constant, simpler and correct outside Composer too). Public readonly
     properties `checks`, `incidents`, `statusPages`, `maintenanceWindows`, `channels`.
     `request(string $method, string $path, ?array $body = null, array $query = []): mixed`
     returns the decoded JSON (`null` on 204) with the same auth, retries and errors. The org is
     injected into `{org}`, never an argument.
   - `Http/CurlTransport.php` behind a small `Http/Transport` interface (one `send()` method
     returning status, headers, body), so retry tests can inject a fake transport. This interface
     is internal (`@internal`), not the public "fake client" the issue rules out.
   - Retries in the client: 2 by default, exponential backoff with jitter (0.5 s base, capped) on
     connection errors, timeouts, 429 and 5xx; a 429 waits for `Retry-After` (seconds, capped at
     60 s); a `POST` is retried only on 429; `max_retries => 0` disables. Sleep goes through an
     injectable callable so tests do not wait.
   - `Exception/`: `SolidPingException` (base, extends `\RuntimeException`), `ApiException` with
     public readonly `status`, `errorCode` (the API `code`: PHP's `Exception::$code` is an int and
     taken), `title`, `detail`, `fields`, message = `detail ?? title`; subclasses
     `NotFoundException` (404), `AuthenticationException` (401), `PermissionDeniedException` (403),
     `ValidationException` (400, 422), `ConflictException` (409), `RateLimitException` (429);
     `ConnectionException` (extends `SolidPingException`) and `TimeoutException` (extends
     `ConnectionException`). Any other status is a plain `ApiException`.
   - `Pagination/Page iterator`: `list()` returns a `\Generator` (or `\IteratorAggregate`) of
     models that follows `pagination.cursor`, unwraps `data`, and stops as described in Problem.
     Lazy: no request until iterated.
   - `Resource/Checks.php`, `Incidents.php`, `StatusPages.php`, `MaintenanceWindows.php`,
     `Channels.php`: `list(array $params = [])`, `get(string $id)`, `create(array $params)`,
     `update(string $id, array $params)`, `delete(string $id): void`, where the API has them, plus
     `Checks::runNow`, `Incidents::acknowledge` (→ `/ack`), `unacknowledge` (→ `/unack`), `snooze`,
     `unsnooze`, `resolve`. Arguments are the API field names unchanged. `update` uses the method
     the API declares on the item path (`PATCH` when present).
   - `SOLIDPING_LOG=debug`: one line per request (method, path, status, duration, attempt) to
     `STDERR` via `error_log` or a `logger` option accepting a PSR-3-compatible object without
     requiring `psr/log` (duck-typed `debug()` call). Recommended: `STDERR` by default plus an
     optional `logger` callable. The token and the `Authorization` header are never logged.
5. **Static analysis and style.** PHPStan `level: max` on `src/` and `tools/` (the generated
   code included, which forces the generator to emit precise types), `phpstan.neon.dist`
   committed. php-cs-fixer with `@PER-CS` rules, `.php-cs-fixer.dist.php` committed.
6. **CI** (`.github/workflows/ci.yml`): on pull requests and pushes to `main`.
   - `lint`: `composer validate --strict`, cs-fixer `--dry-run`, PHPStan.
   - `test`: matrix PHP `8.4` and the latest (`8.5`), `shivammathur/setup-php` with `curl`,
     `json`; a `services:` container `ghcr.io/fclairamb/solidping:<version>` with
     `SP_RUN_MODE=test` on port 4000. The tag is read from the `Makefile` in a first step and
     passed as a job output, since `services:` cannot read a file: a `version` job outputs it and
     `test` `needs` it. Wait for health, then `vendor/bin/phpunit` with `SOLIDPING_URL`,
     `SOLIDPING_ORG=test`, `SOLIDPING_TOKEN=test`.
   - `generated`: run `make generate` and fail if `git diff --exit-code src/Generated` is not
     empty (generated code is in sync with `SOLIDPING_VERSION`), except on `solidping-bump` PRs
     where the next item applies.
7. **Renovate bump flow** (`.github/workflows/regenerate.yml`): on a PR labelled `solidping-bump`
   (same-repo branch only, never a fork), check out the PR branch with `CI_PAT`, run
   `make generate`, and when `src/Generated` changed commit `chore: regenerate from SolidPing
   <version>` and push it (the push with `CI_PAT` triggers CI again, which tests against the new
   image). No change: nothing is committed and the PR is only the version bump.
8. **README.** Install, the issue's three samples (quickstart, explicit configuration and errors,
   `request()`), retries, timeout, debug logging, PHP 8.4 minimum. Keep "not published yet" until
   the first tag is on Packagist. `AGENTS.md`: the layout (`src/Generated/` never edited by hand),
   `make generate`, `make test-server` + `make test` locally, the Docker fallback.
9. **Release.** `release-please.yml` needs nothing more (no publish step). If the `VERSION`
   constant route is taken, add `"extra-files": ["src/Client.php"]` to the package in
   `release-please-config.json`. Registering the package on Packagist and its GitHub hook is
   Florent's to do once: say so in the PR body.

## Tests

PHPUnit, against the test-mode server unless stated.

- `tests/QuickstartTest.php`: the README samples extracted from `README.md` (fenced `php` blocks)
  and executed unchanged, with the env pointing at the test server; the explicit-config sample
  gets its `url`/`org`/`token` replaced by the test values only (the one adaptation, documented in
  the test). Covers: create a check, list `status => down`, acknowledge active incidents,
  `NotFoundException` on `checks->get('missing')`, `request('GET', '/api/v1/orgs/test/regions')`.
- `tests/ResourcesTest.php`: create/get/update/list/delete round trip for each of the five
  resources; `list` with a small `size` crossing at least two pages and stopping on the last one;
  `checks->runNow`; incident actions on an incident produced by a failing check (an HTTP check on
  an unroutable URL with a short interval) or skipped with a clear message if none appears within
  the timeout.
- `tests/ErrorsTest.php`: bad token → `AuthenticationException`; 404 → `NotFoundException` with
  `status`, `errorCode`, `title`; invalid body → `ValidationException` with `fields`.
- `tests/RetryTest.php` (fake transport, the only place without the real server): 503 then 200 is
  retried; `POST` on 503 is not; 429 with `Retry-After: 2` sleeps 2 s (injected sleeper);
  `max_retries => 0` makes one call; connection error → `ConnectionException` after the retries;
  timeout → `TimeoutException`; unknown error code with status 409 → `ConflictException`.
- `tests/ModelTest.php`: unknown response field kept in `toArray()`; unknown enum value
  (`x-gopher`) accepted; nested models hydrated.
- `tests/LoggingTest.php`: `SOLIDPING_LOG=debug` logs the request line and never the token.
- `tests/UserAgentTest.php`: `User-Agent: solidping-php/<version>` sent (fake transport).

## To verify

- That `GET /checks/{checkUid}` accepts a slug, as the sample `checks->get('missing')` and the
  create sample (`$check->slug`) suggest. If it takes only a uid, `get()` still passes the string
  through: the 404 sample works either way.
- That `listChecks` accepts `size`/`cursor` like `listIncidents` (the Problem section lists only
  `status`, `labels`, `with`, `internal`, `sort`). If checks are not paginated, the iterator must
  still work on a single unpaginated `data` page.

## Resolved open questions

1. Use the small in-repo generator `tools/generate.php` with `symfony/yaml` as a dev-only dependency and plain string templates. (autopilot: recommended answer)
2. `list` returns a `\Generator<int, Model>`. (autopilot: recommended answer)

## Original open questions (resolved above)

1. **Which generator?** Recommended: a small in-repo generator, `tools/generate.php`, using
   `symfony/yaml` (dev only) and plain string templates, emitting the models, the operation table
   and the PHPDoc shapes described above. It keeps the runtime at `curl` + `json`, keeps unknown
   fields and open enums by construction, emits PHPStan-clean code, and matches "thin layer".
   Trade-off: more code to own than `openapi-generator`'s `php` target or `jane-php`, whose output
   requires Guzzle/PSR-18/Symfony serializer at runtime and a wrapping layer to hide its surface,
   which the issue rules out.
2. **`list` return type.** Recommended: `\Generator<int, Model>` (simple, lazy, `foreach`-able as
   the samples need). Trade-off: a generator cannot be rewound; acceptable, since the issue wants
   "one way to list".

## Closing the issue

This spec closes #1. The implementing PR body **must** carry a `Closes #1` line so the
squash-merge closes it. When the spec is archived to `specs/done/`, verify the issue is closed
and, if the merge did not close it, close it by hand:

    gh issue close 1 --comment "Implemented by <PR or commit>; spec: <archived spec path>"
