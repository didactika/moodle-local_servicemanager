---
id: UC-005
name: changeWebServicesStatus
title: Turn the web services on or off
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Turn the web services on or off — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeWebServicesStatus/README.md) | [Analysis](../../../analysis/use-cases/changeWebServicesStatus/README.md) | **Design** | [Implementation](../../../implementation/use-cases/changeWebServicesStatus/README.md) | [Tests](../../../implementation/use-cases/changeWebServicesStatus/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/changeWebServicesStatus/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `set_web_services::execute` | web service | `classes/external/set_web_services.php:62` |
| `pages/web_services.php` | page | `pages/web_services.php:33` |
| `web_services::apply` | method | `classes/local/web_services.php:38` |
| `ws_status::describe` | method | `classes/output/ws_status.php:44` |
| `Summary` | React component | `js/esm/src/components/dashboard/Summary.tsx:36` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_servicemanager_set_web_services` | `enable`, `protocol` | `message`, `enabled`, `level`, `protocols`, `canConfigure` and the links | `invalidparameter`; no capability |
| `pages/web_services.php` | `enable`, `protocol`, `returnurl`, `sesskey` | the dashboard, with a message; it is the way without scripts | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `config` (`enablewebservices`, `webserviceprotocols`) | update |
| `config_log` | create |
