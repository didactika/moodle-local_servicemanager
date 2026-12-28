---
id: UC-019
name: deleteOldVersions
title: Eliminar las versiones antiguas
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Eliminar las versiones antiguas — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOldVersions/README.md) | [Análisis](../../../analysis/use-cases/deleteOldVersions/README.md) | [Diseño](../../../design/use-cases/deleteOldVersions/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteOldVersions/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteOldVersions/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `version_cleanup_task::execute` | tarea programada | `classes/task/version_cleanup_task.php:41` | sí |
| Programación | tarea programada | `db/tasks.php:52` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Sin prueba automática | flujo principal, A1 |  | sin ejecutar |
