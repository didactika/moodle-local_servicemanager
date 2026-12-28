---
id: UC-017
name: followServiceState
title: Follow the state of a service
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Follow the state of a service — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/followServiceState/README.md) | [Analysis](../../../analysis/use-cases/followServiceState/README.md) | [Design](../../../design/use-cases/followServiceState/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/followServiceState/README.md#tests) |

Design: [README](../../../design/use-cases/followServiceState/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `observer::webservice_service_updated` | observer | `classes/observer.php:35` | yes |
| `manager::adopt_service_state` | method | `classes/schema/manager.php:245` | yes |
| `manager::is_enabled` | method | `classes/schema/manager.php:232` | yes |
| `provisioner::set_enabled` | method | `classes/schema/provisioner.php:230` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A schema takes the state given in Moodle | main flow, RN-014 | `tests/service_state_test.php:101` | passing |
| A service enabled in Moodle enables its schema | main flow | `tests/service_state_test.php:122` | passing |
| No automated test | A1 |  | not run |
