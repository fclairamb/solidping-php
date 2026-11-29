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
