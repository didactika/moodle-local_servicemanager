---
id: UC-003
name: rollbackSchema
title: Restore an earlier version
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Restore an earlier version — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/rollbackSchema/README.md) | [Analysis](../../../analysis/use-cases/rollbackSchema/README.md) | **Design** | [Implementation](../../../implementation/use-cases/rollbackSchema/README.md) | [Tests](../../../implementation/use-cases/rollbackSchema/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/rollbackSchema/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `rollback_schema::execute` | web service | `classes/external/rollback_schema.php:56` |
| `pages/history.php` | page | `pages/history.php:66` |
| `history_manager::rollback` | method | `classes/schema/history_manager.php:148` |
| `manager::restore_schema` | method | `classes/schema/manager.php:102` |
| `version_policy::check_rollback` | method | `classes/schema/version_policy.php:53` |
| `provisioner::reconcile` | method | `classes/schema/provisioner.php:137` |
| `confirmRollback` | React component | `js/esm/src/History.tsx:73` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_servicemanager_rollback_schema` | `id`, `historyid` | `id`, `version`, `rows` | `schema_not_found`, `historynotfound`, `error_invalid_yaml`; no capability |
| `pages/history.php` | `id`, `action=rollback`, `historyid`, `confirm`, `sesskey` | the page of the schema, with a message; it is the way without scripts | the history, with the reason |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_history` | read, and create for the backup |
| `local_servicemanager_schemas` | update |
| `role_capabilities`, `external_services_functions`, `external_services_users` | create and delete |
