---
id: UC-017
name: followServiceState
title: Follow the state of a service
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Follow the state of a service — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/followServiceState/README.md) | [Analysis](../../../analysis/use-cases/followServiceState/README.md) | **Design** | [Implementation](../../../implementation/use-cases/followServiceState/README.md) | [Tests](../../../implementation/use-cases/followServiceState/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/followServiceState/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `observer::webservice_service_updated` | observer | `classes/observer.php:35` |
| `manager::adopt_service_state` | method | `classes/schema/manager.php:245` |
| `manager::is_enabled` | method | `classes/schema/manager.php:232` |
| `provisioner::set_enabled` | method | `classes/schema/provisioner.php:230` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `webservice_service_updated` | `objectid`: the external service | none | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_servicemanager_schemas` | read and update |
| `external_services`, `user` | read and update |
