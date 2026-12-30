---
id: UC-020
name: validateSchemas
title: Validate the stored schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-020 Validate the stored schemas — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/validateSchemas/README.md) | [Analysis](../../../analysis/use-cases/validateSchemas/README.md) | **Design** | [Implementation](../../../implementation/use-cases/validateSchemas/README.md) | [Tests](../../../implementation/use-cases/validateSchemas/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/validateSchemas/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `scheduled_validation_task::execute` | scheduled task | `classes/task/scheduled_validation_task.php:41` |
| `validator::validate_content` | method | `classes/schema/validator.php:252` |
| `validation_store::record` | method | `classes/schema/validation_store.php:39` |
| `manager::send_validation_report` | method | `classes/notification/manager.php:73` |
| Schedule | scheduled task | `db/tasks.php:62` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `scheduled_validation_task::execute` | `notification_level`, `notification_emails`, `notify_admins` | lines in the log of the task, a result for each schema and, when a failure is new, a notice | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_schemas`, `external_functions`, `role`, `user` | read |
| `local_servicemanager_results` | create and update |
