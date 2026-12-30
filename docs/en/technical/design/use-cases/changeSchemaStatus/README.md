---
id: UC-008
name: changeSchemaStatus
title: Enable or disable a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Enable or disable a schema — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeSchemaStatus/README.md) | [Analysis](../../../analysis/use-cases/changeSchemaStatus/README.md) | **Design** | [Implementation](../../../implementation/use-cases/changeSchemaStatus/README.md) | [Tests](../../../implementation/use-cases/changeSchemaStatus/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/changeSchemaStatus/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `set_enabled::execute` | web service | `classes/external/set_enabled.php:53` |
| `pages/bulk_action.php` | page | `pages/bulk_action.php:30` |
| `manager::set_enabled` | method | `classes/schema/manager.php:193` |
| `provisioner::set_enabled` | method | `classes/schema/provisioner.php:242` |
| `setSchemaEnabled` | service module | `js/esm/src/services/api.ts:42` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_servicemanager_set_enabled` | `id`, `enabled` | `id`, `enabled` | `schema_not_found`; no capability |
| `pages/bulk_action.php` | `action`, `ids`, `sesskey` | the dashboard, with how many changed | `no_schemas_selected` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_schemas` | update |
| `external_services`, `user` | update |
