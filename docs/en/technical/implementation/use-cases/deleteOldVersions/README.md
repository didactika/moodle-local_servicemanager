---
id: UC-019
name: deleteOldVersions
title: Delete the old versions
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Delete the old versions — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOldVersions/README.md) | [Analysis](../../../analysis/use-cases/deleteOldVersions/README.md) | [Design](../../../design/use-cases/deleteOldVersions/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteOldVersions/README.md#tests) |

Design: [README](../../../design/use-cases/deleteOldVersions/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `version_cleanup_task::execute` | scheduled task | `classes/task/version_cleanup_task.php:41` | yes |
| Schedule | scheduled task | `db/tasks.php:52` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| No automated test | main flow, A1 |  | not run |
