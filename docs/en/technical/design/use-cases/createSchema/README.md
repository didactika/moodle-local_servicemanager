---
id: UC-001
name: createSchema
title: Create a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Create a schema — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createSchema/README.md) | [Analysis](../../../analysis/use-cases/createSchema/README.md) | **Design** | [Implementation](../../../implementation/use-cases/createSchema/README.md) | [Tests](../../../implementation/use-cases/createSchema/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/createSchema/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/create.php` | page | `pages/create.php:38` |
| `guided_schema_form::validation` | form | `classes/form/guided_schema_form.php:377` |
| `create_schema_form::validation` | form | `classes/form/create_schema_form.php:67` |
| `create_schema::execute` | web service | `classes/external/create_schema.php:58` |
| `get_suggestions::execute` | web service | `classes/external/get_suggestions.php:54` |
| `manager::store_new_schema` | method | `classes/schema/manager.php:265` |
| `validator::validate` | method | `classes/schema/validator.php:53` |
| `provisioner::provision` | method | `classes/schema/provisioner.php:81` |
| `history_manager::save_version` | method | `classes/schema/history_manager.php:40` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/create.php` | `mode`, `reviewbutton`, `generatetoken`, the fields of the form | the page of the schema, with `newtoken=1` | errors next to the field, or `error_invalid_yaml` |
| `local_servicemanager_create_schema` | `yamlcontent`, `generatetoken` | `id`, `status`, `message`, `token` | `error_invalid_yaml`; no capability |
| `local_servicemanager_get_suggestions` | `kind`, `query` | up to 20 pairs of `value` and `label` | `invalid_parameter_exception` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_schemas`, `local_servicemanager_history` | create |
| `user`, `role`, `role_capabilities`, `role_assignments`, `external_services`, `external_services_functions`, `external_services_users`, `external_tokens` | create |
| session cache `newtoken` | create |
