---
id: UC-004
name: checkHealth
title: Check the health of the schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Check the health of the schemas — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/checkHealth/README.md) | [Analysis](../../../analysis/use-cases/checkHealth/README.md) | **Design** | [Implementation](../../../implementation/use-cases/checkHealth/README.md) | [Tests](../../../implementation/use-cases/checkHealth/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/checkHealth/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `health_check::execute` | scheduled task | `classes/task/health_check.php:48` |
| `health_check::report` | method | `classes/task/health_check.php:114` |
| `inspector::inspect` | method | `classes/health/inspector.php:79` |
| `status_summary::describe` | method | `classes/health/status_summary.php:39` |
| `manager::send_daily_report` | method | `classes/notification/manager.php:41` |
| `manager::adopt_service_state` | method | `classes/schema/manager.php:258` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `health_check::execute` | `healthcheck_enabled`, `notification_level`, `notification_emails`, `notify_admins` | a status and a check for each schema, and a mail | none; the reason is in the check |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_logs` | create |
| `local_servicemanager_schemas` | update |
| `external_functions`, `external_services`, `external_tokens`, `user` | read |
