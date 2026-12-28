---
id: UC-018
name: deleteOldChecks
title: Eliminar las comprobaciones antiguas
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Eliminar las comprobaciones antiguas — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOldChecks/README.md) | [Análisis](../../../analysis/use-cases/deleteOldChecks/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/deleteOldChecks/README.md) | [Pruebas](../../../implementation/use-cases/deleteOldChecks/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/deleteOldChecks/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `cleanup_logs::execute` | tarea programada | `classes/task/cleanup_logs.php:41` |
| Programación | tarea programada | `db/tasks.php:42` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `cleanup_logs::execute` | `cleanup_enabled`, `cleanup_retention_days` | líneas en el registro de la tarea | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_logs` | eliminación |
