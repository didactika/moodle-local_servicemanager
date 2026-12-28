---
id: UC-011
name: exportSchemas
title: Export schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Export schemas — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/exportSchemas/README.md) | [Analysis](../../../analysis/use-cases/exportSchemas/README.md) | **Design** | [Implementation](../../../implementation/use-cases/exportSchemas/README.md) | [Tests](../../../implementation/use-cases/exportSchemas/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/exportSchemas/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/export.php` | page | `pages/export.php:57` |
| `pages/bulk_action.php` | page | `pages/bulk_action.php:90` |
| `manager::get_all_schemas` | method | `classes/schema/manager.php:156` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/export.php` | `id` or `all` | a YAML file or a ZIP | `schemanotfound_error`, `no_schemas_to_export`, `zipcreationfailed_error` |
| `pages/bulk_action.php` | `action=export`, `ids`, `sesskey` | a ZIP; an ID that does not exist is left out | `no_schemas_selected`, `export_error` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_schemas` | read |
| temporary folder of Moodle | create and delete |
