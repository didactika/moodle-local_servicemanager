---
id: UC-014
name: openVersion
title: Open a past version
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Open a past version — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openVersion/README.md) | [Analysis](../../../analysis/use-cases/openVersion/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openVersion/README.md) | [Tests](../../../implementation/use-cases/openVersion/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openVersion/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/view_history.php` | page | `pages/view_history.php:42` |
| `schema_page::for_history` | method | `classes/output/schema_page.php:77` |
| `history_manager::get_version` | method | `classes/schema/history_manager.php:115` |
| `yaml_parser::parse_stored` | method | `classes/schema/yaml_parser.php:55` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/view_history.php` | `historyid` | the page of the version | `historynotfound`; no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_history`, `external_functions` | read |
