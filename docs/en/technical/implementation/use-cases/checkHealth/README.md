---
id: UC-004
name: checkHealth
title: Check the health of the schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Check the health of the schemas — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/checkHealth/README.md) | [Analysis](../../../analysis/use-cases/checkHealth/README.md) | [Design](../../../design/use-cases/checkHealth/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/checkHealth/README.md#tests) |

Design: [README](../../../design/use-cases/checkHealth/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `health_check::execute` | scheduled task | `classes/task/health_check.php:48` | yes |
| `health_check::report` | method | `classes/task/health_check.php:114` | yes |
| `inspector::inspect` | method | `classes/health/inspector.php:79` | yes |
| `status_summary::describe` | method | `classes/health/status_summary.php:39` | yes |
| `manager::send_daily_report` | method | `classes/notification/manager.php:41` | yes |
| `manager::adopt_service_state` | method | `classes/schema/manager.php:258` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The check runs by default | main flow | `tests/service_state_test.php:188` | passing |
| The findings are said with strings of the plugin | main flow | `tests/status_summary_test.php:93` | passing |
| It takes a state changed without an event | RN-014 | `tests/service_state_test.php:138` | passing |
| Every address gets the report once | main flow | `tests/notification_manager_test.php:53` | passing |
| The report is titled with the site | main flow | `tests/notification_manager_test.php:35` | passing |
| The level says when the report is sent | A3, RN-015 | `tests/notification_manager_test.php:81` | passing |
| With the check off nothing is checked | A1 | `tests/service_state_test.php:158` | passing |
| The check follows the expiry of a token | RN-022 | `tests/token_expiry_test.php:101` | passing |
| No automated test | A2, A4 |  | not run |
