---
id: UC-006
name: openSchemas
title: Open the dashboard of schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Open the dashboard of schemas — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openSchemas/README.md) | [Analysis](../../../analysis/use-cases/openSchemas/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openSchemas/README.md) | [Tests](../../../implementation/use-cases/openSchemas/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openSchemas/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/dashboard.php` | page | `pages/dashboard.php:31` |
| `dashboard_page` | class | `classes/output/dashboard_page.php:60` |
| `ws_status::describe` | method | `classes/output/ws_status.php:44` |
| `validation_store::worst` | method | `classes/schema/validation_store.php:135` |
| `manager::service_states` | method | `classes/schema/manager.php:224` |
| `get_schemas::execute` | web service | `classes/external/get_schemas.php:51` |
| `Dashboard` | React component | `js/esm/src/Dashboard.tsx:66` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/dashboard.php` | in the address, for the browser: search, status, dates and page | the dashboard | no capability |
| `local_servicemanager_get_schemas` | none | `id`, `schemaid`, `name`, `version`, `enabled`, `timecreated`, `timemodified` | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_schemas`, `external_services`, `local_servicemanager_results` | read |
| settings `enablewebservices` and `webserviceprotocols` | read |
