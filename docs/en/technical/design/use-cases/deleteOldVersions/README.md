---
id: UC-019
name: deleteOldVersions
title: Delete the old versions
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Delete the old versions — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOldVersions/README.md) | [Analysis](../../../analysis/use-cases/deleteOldVersions/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteOldVersions/README.md) | [Tests](../../../implementation/use-cases/deleteOldVersions/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteOldVersions/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `version_cleanup_task::execute` | scheduled task | `classes/task/version_cleanup_task.php:41` |
| Schedule | scheduled task | `db/tasks.php:52` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `version_cleanup_task::execute` | `version_retention_enabled`, `version_retention_max` | lines in the log of the task | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_history` | read and delete |
