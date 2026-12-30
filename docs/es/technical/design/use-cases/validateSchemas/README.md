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
| `validator::validate_content` | método | `classes/schema/validator.php:252` |
| `validation_store::record` | método | `classes/schema/validation_store.php:39` |
| `manager::send_validation_report` | método | `classes/notification/manager.php:73` |
| Programación | tarea programada | `db/tasks.php:62` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `scheduled_validation_task::execute` | `notification_level`, `notification_emails`, `notify_admins` | líneas en el registro de la tarea, un resultado por esquema y, si un fallo es nuevo, un aviso | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_schemas`, `external_functions`, `role`, `user` | lectura |
| `local_servicemanager_results` | creación y actualización |
