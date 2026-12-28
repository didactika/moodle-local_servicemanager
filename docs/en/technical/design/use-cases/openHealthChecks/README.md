---
id: UC-016
name: openHealthChecks
title: Open the health checks of a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Open the health checks of a schema — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openHealthChecks/README.md) | [Analysis](../../../analysis/use-cases/openHealthChecks/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openHealthChecks/README.md) | [Tests](../../../implementation/use-cases/openHealthChecks/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openHealthChecks/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/health.php` | page | `pages/health.php:35` |
| `health_page` | class | `classes/output/health_page.php:66` |
| `health_page::counts` | method | `classes/output/health_page.php:184` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/health.php` | `id`, `status`, `page`, `perpage` | one page of checks | `schema_not_found`; no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_logs`, `local_servicemanager_schemas` | read |
