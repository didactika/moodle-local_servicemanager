---
id: UC-006
name: openSchemas
title: Abrir el panel de esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Abrir el panel de esquemas — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openSchemas/README.md) | [Análisis](../../../analysis/use-cases/openSchemas/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openSchemas/README.md) | [Pruebas](../../../implementation/use-cases/openSchemas/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openSchemas/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/dashboard.php` | página | `pages/dashboard.php:31` |
| `dashboard_page` | clase | `classes/output/dashboard_page.php:60` |
| `ws_status::describe` | método | `classes/output/ws_status.php:44` |
| `validation_store::worst` | método | `classes/schema/validation_store.php:135` |
| `manager::service_states` | método | `classes/schema/manager.php:224` |
| `get_schemas::execute` | servicio web | `classes/external/get_schemas.php:51` |
| `Dashboard` | componente React | `js/esm/src/Dashboard.tsx:66` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/dashboard.php` | en la dirección, para el navegador: búsqueda, estado, fechas y página | el panel | falta la capacidad |
| `local_servicemanager_get_schemas` | ninguna | `id`, `schemaid`, `name`, `version`, `enabled`, `timecreated`, `timemodified` | falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_schemas`, `external_services`, `local_servicemanager_results` | lectura |
| ajustes `enablewebservices` y `webserviceprotocols` | lectura |
