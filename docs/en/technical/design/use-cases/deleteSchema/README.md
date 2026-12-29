---
id: UC-009
name: deleteSchema
title: Delete a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Delete a schema — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteSchema/README.md) | [Analysis](../../../analysis/use-cases/deleteSchema/README.md) | **Design** | [Implementation](../../../implementation/use-cases/deleteSchema/README.md) | [Tests](../../../implementation/use-cases/deleteSchema/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/deleteSchema/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/delete.php` | page | `pages/delete.php:56` |
| `pages/bulk_action.php` | page | `pages/bulk_action.php:74` |
| `delete_schema::execute` | web service | `classes/external/delete_schema.php:52` |
| `manager::delete_schema` | method | `classes/schema/manager.php:112` |
| `provisioner::deprovision` | method | `classes/schema/provisioner.php:204` |
| `xmldb_local_servicemanager_uninstall` | function | `db/uninstall.php:24` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/delete.php` | `id`, `confirm`, `sesskey` | the dashboard, with a message | `schema_not_found` |
| `pages/bulk_action.php` | `action`, `ids`, `sesskey` | the dashboard, with how many were deleted and how many failed | `no_schemas_selected` |
| `local_servicemanager_delete_schema` | `id` | `status`, `message` | `schema_not_found`; no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_schemas`, `local_servicemanager_history`, `local_servicemanager_logs`, `local_servicemanager_results` | delete |
| `external_tokens`, `external_services`, `external_services_functions`, `external_services_users`, `role` | delete |
| `user` | mark as deleted, with the function of Moodle |
| Log of the site | create (`schema_deleted`) |
