---
id: UC-017
name: followServiceState
title: Seguir el estado de un servicio
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Seguir el estado de un servicio — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/followServiceState/README.md) | [Análisis](../../../analysis/use-cases/followServiceState/README.md) | [Diseño](../../../design/use-cases/followServiceState/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/followServiceState/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/followServiceState/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `observer::webservice_service_updated` | observador | `classes/observer.php:35` | sí |
| `manager::adopt_service_state` | método | `classes/schema/manager.php:258` | sí |
| `manager::is_enabled` | método | `classes/schema/manager.php:245` | sí |
| `provisioner::set_enabled` | método | `classes/schema/provisioner.php:242` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un esquema toma el estado dado en Moodle | flujo principal, RN-014 | `tests/service_state_test.php:100` | pasa |
| Un servicio activado en Moodle activa su esquema | flujo principal | `tests/service_state_test.php:121` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
