---
id: UC-013
name: openVersions
title: Abrir el historial de versiones
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Abrir el historial de versiones — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openVersions/README.md) | [Análisis](../../../analysis/use-cases/openVersions/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/openVersions/README.md) | [Pruebas](../../../implementation/use-cases/openVersions/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/openVersions/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/history.php` | página | `pages/history.php:33` |
| `version_rows::describe` | método | `classes/output/version_rows.php:39` |
| `version_rows::author` | método | `classes/output/version_rows.php:73` |
| `history_manager::list_versions` | método | `classes/schema/history_manager.php:95` |
| `get_version::execute` | servicio web | `classes/external/get_version.php:54` |
| `getVersionYaml` | módulo de servicio | `js/esm/src/services/api.ts:30` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/history.php` | `id` | el historial | `schema_not_found`; falta la capacidad |
| `local_servicemanager_get_version` | `historyid` | `id`, `yaml` | `historynotfound`; falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_history`, `local_servicemanager_schemas`, `user` | lectura |
