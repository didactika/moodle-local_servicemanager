---
id: UC-015
name: compareVersions
title: Compare two versions
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Compare two versions — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/compareVersions/README.md) | [Analysis](../../../analysis/use-cases/compareVersions/README.md) | **Design** | [Implementation](../../../implementation/use-cases/compareVersions/README.md) | [Tests](../../../implementation/use-cases/compareVersions/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/compareVersions/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/compare.php` | page | `pages/compare.php:38` |
| `compare_page` | class | `classes/output/compare_page.php:75` |
| `version_summary::changes` | method | `classes/schema/version_summary.php:40` |
| `line_diff::rows` | method | `classes/schema/line_diff.php:42` |
| `Compare` | React component | `js/esm/src/Compare.tsx:25` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/compare.php` | `id`, `compare[]` or `v1`, `v2` | the comparison | `missingparam`, `schema_not_found`, `historynotfound`; no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_history`, `user` | read |
