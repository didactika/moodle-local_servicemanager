---
id: UC-018
name: deleteOldChecks
title: Delete the old health checks
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Delete the old health checks — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOldChecks/README.md) | [Analysis](../../../analysis/use-cases/deleteOldChecks/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteOldChecks/README.md) | [Tests](../../../implementation/use-cases/deleteOldChecks/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteOldChecks/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `cleanup_logs::execute` | scheduled task | `classes/task/cleanup_logs.php:41` |
| Schedule | scheduled task | `db/tasks.php:42` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `cleanup_logs::execute` | `cleanup_enabled`, `cleanup_retention_days` | lines in the log of the task | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_logs` | delete |
