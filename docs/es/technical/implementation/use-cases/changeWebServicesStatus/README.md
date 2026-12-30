---
id: UC-005
name: changeWebServicesStatus
title: Activar o desactivar los servicios web
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Activar o desactivar los servicios web — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeWebServicesStatus/README.md) | [Análisis](../../../analysis/use-cases/changeWebServicesStatus/README.md) | [Diseño](../../../design/use-cases/changeWebServicesStatus/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/changeWebServicesStatus/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/changeWebServicesStatus/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `set_web_services::execute` | servicio web | `classes/external/set_web_services.php:62` | sí |
| `pages/web_services.php` | página | `pages/web_services.php:33` | sí |
| `web_services::apply` | método | `classes/local/web_services.php:38` | sí |
| `ws_status::describe` | método | `classes/output/ws_status.php:44` | sí |
| `Summary` | componente React | `js/esm/src/components/dashboard/Summary.tsx:36` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Los servicios web y un protocolo se activan y se desactivan | flujo principal, A1 | `tests/behat/dashboard.feature:105` | pasa |
| El estado solo se muestra en el panel | flujo principal | `tests/behat/schema_actions.feature:21` | pasa |
| No hay enlace cuando no se puede usar o no hace falta | A3 | `tests/ws_status_test.php:48` | pasa |
| Sin prueba automática | A2 |  | sin ejecutar |
