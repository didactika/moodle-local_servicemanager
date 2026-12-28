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
| `validator::validate_content` | method | `classes/schema/validator.php:248` | yes |
| Schedule | scheduled task | `db/tasks.php:62` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| No automated test | main flow, A1, A2 |  | not run |
