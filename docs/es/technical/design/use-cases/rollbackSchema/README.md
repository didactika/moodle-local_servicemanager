---
id: UC-003
name: rollbackSchema
title: Revertir a una versión anterior
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Revertir a una versión anterior — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/rollbackSchema/README.md) | [Análisis](../../../analysis/use-cases/rollbackSchema/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/rollbackSchema/README.md) | [Pruebas](../../../implementation/use-cases/rollbackSchema/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/rollbackSchema/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `rollback_schema::execute` | servicio web | `classes/external/rollback_schema.php:56` |
| `pages/history.php` | página | `pages/history.php:67` |
| `history_manager::rollback` | método | `classes/schema/history_manager.php:148` |
| `manager::restore_schema` | método | `classes/schema/manager.php:102` |
| `version_policy::check_rollback` | método | `classes/schema/version_policy.php:53` |
| `provisioner::reconcile` | método | `classes/schema/provisioner.php:140` |
| `confirmRollback` | componente React | `js/esm/src/History.tsx:73` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_servicemanager_rollback_schema` | `id`, `historyid` | `id`, `version`, `rows` | `schema_not_found`, `historynotfound`, `error_invalid_yaml`; falta la capacidad |
| `pages/history.php` | `id`, `action=rollback`, `historyid`, `confirm`, `sesskey` | la página del esquema, con un mensaje; es la vía sin scripts | el historial, con el motivo |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_history` | lectura, y creación para la copia |
| `local_servicemanager_schemas` | actualización |
| `role_capabilities`, `external_services_functions`, `external_services_users` | creación y eliminación |
