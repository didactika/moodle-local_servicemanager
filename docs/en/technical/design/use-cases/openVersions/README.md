---
id: UC-013
name: openVersions
title: Open the version history
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Open the version history — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openVersions/README.md) | [Analysis](../../../analysis/use-cases/openVersions/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openVersions/README.md) | [Tests](../../../implementation/use-cases/openVersions/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openVersions/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/history.php` | page | `pages/history.php:33` |
| `version_rows::describe` | method | `classes/output/version_rows.php:39` |
| `version_rows::author` | method | `classes/output/version_rows.php:74` |
| `history_manager::list_versions` | method | `classes/schema/history_manager.php:95` |
| `get_version::execute` | web service | `classes/external/get_version.php:55` |
| `getVersionYaml` | service module | `js/esm/src/services/api.ts:30` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/history.php` | `id` | the history | `schema_not_found`; no capability |
| `local_servicemanager_get_version` | `historyid` | `id`, `yaml` | `historynotfound`; no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_history`, `local_servicemanager_schemas`, `user` | read |
