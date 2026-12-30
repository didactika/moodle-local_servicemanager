---
id: UC-020
name: validateSchemas
title: Validate the stored schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-020 Validate the stored schemas — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/validateSchemas/README.md) | [Analysis](../../../analysis/use-cases/validateSchemas/README.md) | [Design](../../../design/use-cases/validateSchemas/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/validateSchemas/README.md#tests) |

Design: [README](../../../design/use-cases/validateSchemas/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `scheduled_validation_task::execute` | scheduled task | `classes/task/scheduled_validation_task.php:41` | yes |
| `validator::validate_content` | method | `classes/schema/validator.php:252` | yes |
| `validation_store::record` | method | `classes/schema/validation_store.php:39` | yes |
| `manager::send_validation_report` | method | `classes/notification/manager.php:73` | yes |
| Schedule | scheduled task | `db/tasks.php:62` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A failure is sent once | main flow, A1, A3, RN-023 | `tests/nightly_validation_test.php:69` | passing |
| Saving and deleting clear the result | RN-023 | `tests/nightly_validation_test.php:91` | passing |
| A schema that failed is marked, filtered and explained | main flow | `tests/behat/dashboard.feature:58` | passing |
| No automated test | A2 |  | not run |
