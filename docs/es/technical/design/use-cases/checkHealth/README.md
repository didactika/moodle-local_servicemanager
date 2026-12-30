---
id: UC-004
name: checkHealth
title: Comprobar el estado de los esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Comprobar el estado de los esquemas — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/checkHealth/README.md) | [Análisis](../../../analysis/use-cases/checkHealth/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/checkHealth/README.md) | [Pruebas](../../../implementation/use-cases/checkHealth/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/checkHealth/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `health_check::execute` | tarea programada | `classes/task/health_check.php:48` |
| `health_check::report` | método | `classes/task/health_check.php:114` |
| `inspector::inspect` | método | `classes/health/inspector.php:79` |
| `status_summary::describe` | método | `classes/health/status_summary.php:39` |
| `manager::send_daily_report` | método | `classes/notification/manager.php:41` |
| `manager::adopt_service_state` | método | `classes/schema/manager.php:258` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `health_check::execute` | `healthcheck_enabled`, `notification_level`, `notification_emails`, `notify_admins` | un estado y una comprobación por esquema, y un correo | ninguno; el motivo está en la comprobación |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_logs` | creación |
| `local_servicemanager_schemas` | actualización |
| `external_functions`, `external_services`, `external_tokens`, `user` | lectura |
