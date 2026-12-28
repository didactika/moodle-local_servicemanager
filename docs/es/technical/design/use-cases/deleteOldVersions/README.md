---
id: UC-019
name: deleteOldVersions
title: Eliminar las versiones antiguas
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Eliminar las versiones antiguas — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOldVersions/README.md) | [Análisis](../../../analysis/use-cases/deleteOldVersions/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteOldVersions/README.md) | [Pruebas](../../../implementation/use-cases/deleteOldVersions/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteOldVersions/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `version_cleanup_task::execute` | tarea programada | `classes/task/version_cleanup_task.php:41` |
| Programación | tarea programada | `db/tasks.php:52` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `version_cleanup_task::execute` | `version_retention_enabled`, `version_retention_max` | líneas en el registro de la tarea | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_history` | lectura y eliminación |
