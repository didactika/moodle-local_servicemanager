---
id: UC-018
name: deleteOldChecks
title: Delete the old health checks
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Delete the old health checks — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOldChecks/README.md) | [Analysis](../../../analysis/use-cases/deleteOldChecks/README.md) | [Design](../../../design/use-cases/deleteOldChecks/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteOldChecks/README.md#tests) |

Design: [README](../../../design/use-cases/deleteOldChecks/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `cleanup_logs::execute` | scheduled task | `classes/task/cleanup_logs.php:41` | yes |
| Schedule | scheduled task | `db/tasks.php:42` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The cleanup deletes what is older than the retention | main flow, RN-017 | `tests/log_retention_test.php:78` | passing |
| The health check keeps what the retention keeps | RN-017 | `tests/log_retention_test.php:60` | passing |
| With the cleanup off nothing is deleted | A1 | `tests/log_retention_test.php:94` | passing |
