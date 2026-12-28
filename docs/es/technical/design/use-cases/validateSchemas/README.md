---
id: UC-020
name: validateSchemas
title: Validar los esquemas guardados
status: draft
origin: code
sourceOfTruth: code
---

# UC-020 Validar los esquemas guardados — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/validateSchemas/README.md) | [Análisis](../../../analysis/use-cases/validateSchemas/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/validateSchemas/README.md) | [Pruebas](../../../implementation/use-cases/validateSchemas/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/validateSchemas/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `scheduled_validation_task::execute` | tarea programada | `classes/task/scheduled_validation_task.php:41` |
| `validator::validate_content` | método | `classes/schema/validator.php:248` |
| Programación | tarea programada | `db/tasks.php:62` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `scheduled_validation_task::execute` | ninguna | líneas en el registro de la tarea | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_schemas`, `external_functions`, `role`, `user` | lectura |
