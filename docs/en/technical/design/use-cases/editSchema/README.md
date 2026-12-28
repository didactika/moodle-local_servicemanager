---
id: UC-002
name: editSchema
title: Change a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Change a schema — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editSchema/README.md) | [Analysis](../../../analysis/use-cases/editSchema/README.md) | **Design** | [Implementation](../../../implementation/use-cases/editSchema/README.md) | [Tests](../../../implementation/use-cases/editSchema/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/editSchema/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/create.php` | page | `pages/create.php:115` |
| `pages/edit.php` | page | `pages/edit.php:33` |
| `guided_schema_form::values_from_yaml` | form | `classes/form/guided_schema_form.php:287` |
| `update_schema::execute` | web service | `classes/external/update_schema.php:58` |
| `manager::says_the_same` | method | `classes/schema/manager.php:402` |
| `manager::apply_update` | method | `classes/schema/manager.php:310` |
| `version_resolver::resolve` | method | `classes/schema/version_resolver.php:94` |
| `provisioner::reconcile` | method | `classes/schema/provisioner.php:140` |
| `provisioner::deauthorize_removed_users` | method | `classes/schema/provisioner.php:179` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/create.php` | `id`, `mode`, the fields of the form | the page of the schema, and the version when it was adjusted | errors next to the field; `error_id_change_forbidden` |
| `local_servicemanager_update_schema` | `id`, `yamlcontent` | `status`, `message` | `schema_not_found`, `error_invalid_yaml`, `error_id_change_forbidden`; no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_schemas` | update |
| `local_servicemanager_history` | create |
| `user`, `role`, `external_services` | update, or create when it is gone |
| `role_capabilities`, `external_services_functions`, `external_services_users` | create and delete |
