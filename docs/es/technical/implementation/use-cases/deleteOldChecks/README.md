---
id: UC-018
name: deleteOldChecks
title: Eliminar las comprobaciones antiguas
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Eliminar las comprobaciones antiguas — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOldChecks/README.md) | [Análisis](../../../analysis/use-cases/deleteOldChecks/README.md) | [Diseño](../../../design/use-cases/deleteOldChecks/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteOldChecks/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteOldChecks/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `cleanup_logs::execute` | tarea programada | `classes/task/cleanup_logs.php:41` | sí |
| Programación | tarea programada | `db/tasks.php:42` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La limpieza elimina lo más antiguo que la conservación | flujo principal, RN-017 | `tests/log_retention_test.php:78` | pasa |
| La comprobación de estado respeta lo que se conserva | RN-017 | `tests/log_retention_test.php:60` | pasa |
| Con la limpieza desactivada no se elimina nada | A1 | `tests/log_retention_test.php:94` | pasa |
