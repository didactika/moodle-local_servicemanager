---
id: UC-008
name: changeSchemaStatus
title: Enable or disable a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Enable or disable a schema — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeSchemaStatus/README.md) | [Analysis](../../../analysis/use-cases/changeSchemaStatus/README.md) | [Design](../../../design/use-cases/changeSchemaStatus/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/changeSchemaStatus/README.md#tests) |

Design: [README](../../../design/use-cases/changeSchemaStatus/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `set_enabled::execute` | web service | `classes/external/set_enabled.php:53` | yes |
| `pages/bulk_action.php` | page | `pages/bulk_action.php:30` | yes |
| `manager::set_enabled` | method | `classes/schema/manager.php:191` | yes |
| `provisioner::set_enabled` | method | `classes/schema/provisioner.php:237` | yes |
| `setSchemaEnabled` | service module | `js/esm/src/services/api.ts:42` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A schema is disabled and enabled through its web service | main flow | `tests/external_actions_test.php:52` | passing |
| Disabling a schema updates its page | main flow | `tests/behat/schema_actions.feature:12` | passing |
| The service and the user follow the schema | RN-009 | `tests/manager_test.php:176` | passing |
| Choosing a schema shows the actions on it | A1 | `tests/behat/dashboard.feature:58` | passing |
| Whoever cannot manage schemas is refused | A2 | `tests/external_actions_test.php:120` | passing |
