---
id: UC-020
name: validateSchemas
title: Validar los esquemas guardados
status: draft
origin: code
sourceOfTruth: code
---

# UC-020 Validar los esquemas guardados — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/validateSchemas/README.md) | [Análisis](../../../analysis/use-cases/validateSchemas/README.md) | [Diseño](../../../design/use-cases/validateSchemas/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/validateSchemas/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/validateSchemas/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `scheduled_validation_task::execute` | tarea programada | `classes/task/scheduled_validation_task.php:41` | sí |
| `validator::validate_content` | método | `classes/schema/validator.php:252` | sí |
| `validation_store::record` | método | `classes/schema/validation_store.php:39` | sí |
| `manager::send_validation_report` | método | `classes/notification/manager.php:73` | sí |
| Programación | tarea programada | `db/tasks.php:62` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un fallo se envía una vez | flujo principal, A1, A3, RN-023 | `tests/nightly_validation_test.php:69` | pasa |
| Guardar y eliminar borran el resultado | RN-023 | `tests/nightly_validation_test.php:91` | pasa |
| Un esquema que falló se marca, se filtra y se explica | flujo principal | `tests/behat/dashboard.feature:58` | pasa |
| Sin prueba automática | A2 |  | sin ejecutar |
