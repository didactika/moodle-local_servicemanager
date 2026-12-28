---
id: UC-017
name: followServiceState
title: Seguir el estado de un servicio
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Seguir el estado de un servicio — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/followServiceState/README.md) | [Análisis](../../../analysis/use-cases/followServiceState/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/followServiceState/README.md) | [Pruebas](../../../implementation/use-cases/followServiceState/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/followServiceState/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `observer::webservice_service_updated` | observador | `classes/observer.php:35` |
| `manager::adopt_service_state` | método | `classes/schema/manager.php:245` |
| `manager::is_enabled` | método | `classes/schema/manager.php:232` |
| `provisioner::set_enabled` | método | `classes/schema/provisioner.php:242` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `webservice_service_updated` | `objectid`: el servicio externo | ninguna | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_schemas` | lectura y actualización |
| `external_services`, `user` | lectura y actualización |
