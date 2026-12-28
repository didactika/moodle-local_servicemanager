---
id: UC-003
name: rollbackSchema
title: Restore an earlier version
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Restore an earlier version — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/rollbackSchema/README.md) | [Analysis](../../../analysis/use-cases/rollbackSchema/README.md) | [Design](../../../design/use-cases/rollbackSchema/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/rollbackSchema/README.md#tests) |

Design: [README](../../../design/use-cases/rollbackSchema/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `rollback_schema::execute` | web service | `classes/external/rollback_schema.php:56` | yes |
| `pages/history.php` | page | `pages/history.php:66` | yes |
| `history_manager::rollback` | method | `classes/schema/history_manager.php:148` | yes |
| `manager::restore_schema` | method | `classes/schema/manager.php:102` | yes |
| `version_policy::check_rollback` | method | `classes/schema/version_policy.php:53` | yes |
| `provisioner::reconcile` | method | `classes/schema/provisioner.php:137` | yes |
| `confirmRollback` | React component | `js/esm/src/History.tsx:73` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A schema goes back and the history is returned | main flow | `tests/external_actions_test.php:66` | passing |
| Rolling back asks and changes the history in place | main flow | `tests/behat/compare.feature:65` | passing |
| A rollback may go to a lower version | RN-007 | `tests/manager_update_test.php:172` | passing |
| A rollback restores the additional users | RN-012 | `tests/manager_update_test.php:542` | passing |
| A version of another schema is refused | A2 | `tests/external_actions_test.php:90` | passing |
| No automated test | A1, A3 |  | not run |
