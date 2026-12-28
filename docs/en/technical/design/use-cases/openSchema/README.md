---
id: UC-007
name: openSchema
title: Open a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Open a schema — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openSchema/README.md) | [Analysis](../../../analysis/use-cases/openSchema/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openSchema/README.md) | [Tests](../../../implementation/use-cases/openSchema/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openSchema/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/view.php` | page | `pages/view.php:45` |
| `schema_page::for_schema` | method | `classes/output/schema_page.php:65` |
| `health_page::summary` | method | `classes/output/health_page.php:147` |
| `manager::is_enabled` | method | `classes/schema/manager.php:232` |
| `get_schema::execute` | web service | `classes/external/get_schema.php:52` |
| `FunctionsPanel` | React component | `js/esm/src/components/schema/FunctionsPanel.tsx:28` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/view.php` | `id`, `newtoken` | the page of the schema | `schema_not_found`; no capability |
| `local_servicemanager_get_schema` | `id` | `id`, `schemaid`, `name`, `version`, `description`, `yaml_content`, `enabled`, `timecreated`, `timemodified` | `invalidrecord`; no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_schemas`, `local_servicemanager_logs` | read |
| `user`, `role`, `external_services`, `external_functions` | read |
