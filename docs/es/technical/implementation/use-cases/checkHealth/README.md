---
id: UC-004
name: checkHealth
title: Comprobar el estado de los esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Comprobar el estado de los esquemas — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/checkHealth/README.md) | [Análisis](../../../analysis/use-cases/checkHealth/README.md) | [Diseño](../../../design/use-cases/checkHealth/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/checkHealth/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/checkHealth/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `health_check::execute` | tarea programada | `classes/task/health_check.php:48` | sí |
| `health_check::report` | método | `classes/task/health_check.php:114` | sí |
| `inspector::inspect` | método | `classes/health/inspector.php:79` | sí |
| `status_summary::describe` | método | `classes/health/status_summary.php:39` | sí |
| `manager::send_daily_report` | método | `classes/notification/manager.php:41` | sí |
| `manager::adopt_service_state` | método | `classes/schema/manager.php:258` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La comprobación se ejecuta de forma predeterminada | flujo principal | `tests/service_state_test.php:188` | pasa |
| Los hallazgos se dicen con textos del plugin | flujo principal | `tests/status_summary_test.php:93` | pasa |
| Toma un estado cambiado sin evento | RN-014 | `tests/service_state_test.php:138` | pasa |
| Cada dirección recibe el informe una vez | flujo principal | `tests/notification_manager_test.php:53` | pasa |
| El informe lleva el nombre del sitio | flujo principal | `tests/notification_manager_test.php:35` | pasa |
| El nivel indica cuándo se envía el informe | A3, RN-015 | `tests/notification_manager_test.php:81` | pasa |
| Con la comprobación desactivada no se comprueba nada | A1 | `tests/service_state_test.php:158` | pasa |
| La comprobación sigue la caducidad de un token | RN-022 | `tests/token_expiry_test.php:101` | pasa |
| Sin prueba automática | A2, A4 |  | sin ejecutar |
