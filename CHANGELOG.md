# Changelog

## [0.15.0](https://github.com/fclairamb/solidping-php/compare/v0.14.0...v0.15.0) (2026-12-19)


### Features

* **api:** SDK now tracks SolidPing v0.72.0 ([#41](https://github.com/fclairamb/solidping-php/issues/41)) ([88d0793](https://github.com/fclairamb/solidping-php/commit/88d079353c52066485ec76c1f3361d68d17d7364))
  * **Checks:** `Check` and `CheckListItem` say when a check was last disabled (`disabledAt`, omitted while it is enabled)

## [0.14.0](https://github.com/fclairamb/solidping-php/compare/v0.13.0...v0.14.0) (2026-12-18)


### Features

* **api:** SDK now tracks SolidPing v0.71.0 ([#39](https://github.com/fclairamb/solidping-php/issues/39)) ([8ad3a5b](https://github.com/fclairamb/solidping-php/commit/8ad3a5ba2b652210da435148e5271c6d6c96de01))
  * **Check templates:** `Check` and `CheckListItem` expose the template a check is shared as (`template`: `TemplateInfo`, with its visibility and expected secrets) and the template it was created from (`templateSource`: `TemplateSourceInfo`, with its kind, ref, hash and state)
  * **Status pages:** `StatusPageSettings` can hide the past incidents and recent updates sections (`pastIncidents` / `recentUpdates`, each with a `hidden` flag)
  * `Channel` says when its credential settings were masked for a caller who is not an org admin (`masked`)

## [0.13.0](https://github.com/fclairamb/solidping-php/compare/v0.12.0...v0.13.0) (2026-12-17)


### Features

* **api:** SDK now tracks SolidPing v0.70.0 ([#37](https://github.com/fclairamb/solidping-php/issues/37)) ([68fcf5d](https://github.com/fclairamb/solidping-php/commit/68fcf5d32f096fd9739a87ed3e991ea76478925d))
  * **Audit streams:** channels can stream the organization's audit log: `auditStream` on create/update channel requests (`AuditStreamRequest`), and `Channel` exposes it with its delivery status (`AuditStreamStatus`: state, pending count, last error, pause/stop reason)
  * **Sample checks:** `sample` flag on checks (`Check`, `CheckListItem`, `UpdateCheckRequest`, with `sampleState`) and a `sample` filter on `listChecks`
  * `Channel` lists the names of its secret headers (`secretHeaderNames`)

## [0.12.0](https://github.com/fclairamb/solidping-php/compare/v0.11.0...v0.12.0) (2026-12-15)


### Features

* **api:** SDK now tracks SolidPing v0.69.2 (no change to the API surface since v0.69.1) ([#35](https://github.com/fclairamb/solidping-php/issues/35)) ([c308c6d](https://github.com/fclairamb/solidping-php/commit/c308c6d83850b66fd1d3e1095a934e1ea9aaca02))

## [0.11.0](https://github.com/fclairamb/solidping-php/compare/v0.10.0...v0.11.0) (2026-12-14)


### Features

* **api:** SDK now tracks SolidPing v0.69.1 (no change to the API surface since v0.69.0) ([#33](https://github.com/fclairamb/solidping-php/issues/33)) ([773e67a](https://github.com/fclairamb/solidping-php/commit/773e67a5b5bf543615eafada412d239a6bc7c4e0))

## [0.10.0](https://github.com/fclairamb/solidping-php/compare/v0.9.0...v0.10.0) (2026-12-14)


### Features

* **api:** SDK regenerated from SolidPing v0.69.0's API: status pages can set how often their public page refreshes itself (`refreshIntervalSeconds`, default 30 s, one of 0, 15, 30, 60 or 300, 0 turning the automatic refresh off) on `StatusPage`, `CreateStatusPageRequest` and `UpdateStatusPageRequest`; checks gain the `mqtt-listen` type (`Check::TYPE_MQTT_LISTEN`) ([#31](https://github.com/fclairamb/solidping-php/issues/31)) ([b7d5437](https://github.com/fclairamb/solidping-php/commit/b7d5437d8f80793bc40db124074930aadaef0b4a))

## [0.9.0](https://github.com/fclairamb/solidping-php/compare/v0.8.0...v0.9.0) (2026-12-12)


### Features

* **api:** SDK now tracks SolidPing v0.68.0 (no change to the API surface since v0.67.1) ([#29](https://github.com/fclairamb/solidping-php/issues/29)) ([138df21](https://github.com/fclairamb/solidping-php/commit/138df212f84e4f0c51fa57b8f37381e71db6fbc0))

## [0.8.0](https://github.com/fclairamb/solidping-php/compare/v0.7.0...v0.8.0) (2026-12-10)


### Features

* **api:** SDK regenerated from SolidPing v0.67.1's API (no change to the API surface since v0.67.0) ([#27](https://github.com/fclairamb/solidping-php/issues/27)) ([18cc9b5](https://github.com/fclairamb/solidping-php/commit/18cc9b50e4415e060b67bd81b98bd9b2f1da38f7))

## [0.7.0](https://github.com/fclairamb/solidping-php/compare/v0.6.0...v0.7.0) (2026-12-10)


### Features

* **api:** SDK regenerated from SolidPing v0.67.0's API: status page availability settings gain `excludeMaintenance` (`AvailabilitySettings`, default true), which leaves the probes recorded during an active maintenance window out of the availability bars and percentages, a bar failing or measured only during maintenance rendering as "maintenance" ([#25](https://github.com/fclairamb/solidping-php/issues/25)) ([b46e6c5](https://github.com/fclairamb/solidping-php/commit/b46e6c5e9e0d4f3daa1500074e5de65027b7c2fe))

## [0.6.0](https://github.com/fclairamb/solidping-php/compare/v0.5.0...v0.6.0) (2026-12-08)


### Features

* **api:** SDK regenerated from SolidPing v0.66.0's API: status page components can be aggregates of checks picked by labels or by hand (`selector`, `ResourceSelector`, with `memberCount`, `selectorMatchTotal` and the deleted hand-picked checks); declared incidents list the checks and check groups they cover (`IncidentDetail::$targets`, `IncidentTarget`); checks report whether the caller may edit them (`canEdit`); HTTP checks can reuse their connection between probes (`reuseConnections`, with `connection_reused` in the results) and SSL checks can require a post-quantum key exchange or certificate (`requirePostQuantum`, `requirePostQuantumCertificate`) ([#23](https://github.com/fclairamb/solidping-php/issues/23)) ([52b773a](https://github.com/fclairamb/solidping-php/commit/52b773a5a0ade42ed7c13d8e8c1007d8f0754e11))

## [0.5.0](https://github.com/fclairamb/solidping-php/compare/v0.4.0...v0.5.0) (2026-12-06)


### Features

* **api:** SDK regenerated from SolidPing v0.65.0's API: status page settings gain `subscriptions` (`SubscriptionsSettings`), the visitor subscription widget (email double opt-in and RSS/Atom link), with `hidden` to hide it on the public page while the subscribe endpoints and feeds keep answering ([#21](https://github.com/fclairamb/solidping-php/issues/21)) ([a6c763b](https://github.com/fclairamb/solidping-php/commit/a6c763bf3da1f716c34a8289ea2137f1ba06c515))

## [0.4.0](https://github.com/fclairamb/solidping-php/compare/v0.3.1...v0.4.0) (2026-12-04)


### Features

* **api:** SDK regenerated from SolidPing v0.64.0's API: public incidents list the components they affect (`components`, `PublicComponentImpact`) and their updates the component status changes (`componentChanges`, `ComponentChange`); status counts and status pages gain a `partial` status; status page resources report their own impact; sections get their own `status`, `statusCounts` and `settings` (`StatusPageSectionSettings`) ([#19](https://github.com/fclairamb/solidping-php/issues/19)) ([ea3ab53](https://github.com/fclairamb/solidping-php/commit/ea3ab53763caee127d0f427837a22455a6a213a0))

## [0.3.1](https://github.com/fclairamb/solidping-php/compare/v0.3.0...v0.3.1) (2026-12-03)


### Bug Fixes

* **release:** a SolidPing bump that leaves the API unchanged no longer cuts a new SDK version: generated files stop recording the server version, so only a real API change releases ([#17](https://github.com/fclairamb/solidping-php/issues/17)) ([8d8c62c](https://github.com/fclairamb/solidping-php/commit/8d8c62c869f5eb3da0a1abc61ff3fff855583961))

## [0.3.0](https://github.com/fclairamb/solidping-php/compare/v0.2.0...v0.3.0) (2026-12-03)


### Features

* **api:** SDK regenerated from SolidPing v0.62.1's API (no change to the API surface since v0.62.0) ([#15](https://github.com/fclairamb/solidping-php/issues/15)) ([07432f5](https://github.com/fclairamb/solidping-php/commit/07432f52f8acd38e528b3854172f1cd0c55c7dae))

## [0.2.0](https://github.com/fclairamb/solidping-php/compare/v0.1.0...v0.2.0) (2026-12-03)


### Features

* **api:** SDK regenerated from SolidPing v0.62.0's API (through v0.60.0) ([#11](https://github.com/fclairamb/solidping-php/issues/11), [#13](https://github.com/fclairamb/solidping-php/issues/13)) ([93b610d](https://github.com/fclairamb/solidping-php/commit/93b610df2a973ec8deba44016d799937c08ab747), [64854c0](https://github.com/fclairamb/solidping-php/commit/64854c02754b100d76e6b2a0d84bbdb99738e4e4))

## 0.1.0 (2026-11-29)


### Features

* PHP SDK generated from SolidPing's OpenAPI spec ([#4](https://github.com/fclairamb/solidping-php/issues/4)) ([22b6c6c](https://github.com/fclairamb/solidping-php/commit/22b6c6cefd94b55d60134c6021ede9db3dfd2659))
