---
id: UC-005
name: changeWebServicesStatus
title: Turn the web services on or off
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Turn the web services on or off — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeWebServicesStatus/README.md) | [Analysis](../../../analysis/use-cases/changeWebServicesStatus/README.md) | [Design](../../../design/use-cases/changeWebServicesStatus/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/changeWebServicesStatus/README.md#tests) |

Design: [README](../../../design/use-cases/changeWebServicesStatus/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `set_web_services::execute` | web service | `classes/external/set_web_services.php:62` | yes |
| `pages/web_services.php` | page | `pages/web_services.php:33` | yes |
| `web_services::apply` | method | `classes/local/web_services.php:38` | yes |
| `ws_status::describe` | method | `classes/output/ws_status.php:44` | yes |
| `Summary` | React component | `js/esm/src/components/dashboard/Summary.tsx:36` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The web services and a protocol are turned on and off | main flow, A1 | `tests/behat/dashboard.feature:105` | passing |
| The state is shown on the dashboard only | main flow | `tests/behat/schema_actions.feature:21` | passing |
| There is no link when it cannot be used or is not needed | A3 | `tests/ws_status_test.php:48` | passing |
| No automated test | A2 |  | not run |
