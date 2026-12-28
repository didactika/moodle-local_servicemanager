---
id: UC-010
name: importSchemas
title: Import schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Import schemas — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/importSchemas/README.md) | [Analysis](../../../analysis/use-cases/importSchemas/README.md) | **Design** | [Implementation](../../../implementation/use-cases/importSchemas/README.md) | [Tests](../../../implementation/use-cases/importSchemas/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/importSchemas/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/import.php` | page | `pages/import.php:106` |
| `import_schema_form` | form | `classes/form/import_schema_form.php:35` |
| `importer::import_single` | method | `classes/schema/importer.php:76` |
| `importer::resolve_conflict` | method | `classes/schema/importer.php:165` |
| `importer::with_free_name` | method | `classes/schema/importer.php:206` |
| `import_result_page` | class | `classes/output/import_result_page.php:27` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/import.php` | `importfile`, `conflict_action`: `skip`, `overwrite` or `rename` | the result of each schema: imported, updated, skipped or failed | `import_error_invalid_yaml`, `import_error_no_id`, `import_error_zip`, `import_error_zip_empty` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_schemas`, `local_servicemanager_history` | create and update |
| draft files of the person | read |
