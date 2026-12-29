---
id: UC-006
name: openSchemas
title: Abrir el panel de esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Abrir el panel de esquemas — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openSchemas/README.md) | [Análisis](../../../analysis/use-cases/openSchemas/README.md) | [Diseño](../../../design/use-cases/openSchemas/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openSchemas/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openSchemas/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/dashboard.php` | página | `pages/dashboard.php:31` | sí |
| `dashboard_page` | clase | `classes/output/dashboard_page.php:60` | sí |
| `ws_status::describe` | método | `classes/output/ws_status.php:44` | sí |
| `validation_store::worst` | método | `classes/schema/validation_store.php:135` | sí |
| `manager::service_states` | método | `classes/schema/manager.php:224` | sí |
| `get_schemas::execute` | servicio web | `classes/external/get_schemas.php:51` | sí |
| `Dashboard` | componente React | `js/esm/src/Dashboard.tsx:66` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El resumen indica el estado de los esquemas | flujo principal | `tests/behat/dashboard.feature:20` | pasa |
| Escribir en la búsqueda deja los esquemas que coinciden | flujo principal, RN-011 | `tests/behat/dashboard.feature:37` | pasa |
| El estado se elige en su menú | flujo principal, RN-011 | `tests/behat/dashboard.feature:48` | pasa |
| Un esquema que falló se marca, se filtra y se explica | flujo principal | `tests/behat/dashboard.feature:58` | pasa |
| El estado mostrado es el del servicio | RN-014 | `tests/service_state_test.php:62` | pasa |
| Se leen todos los esquemas | flujo principal | `tests/manager_test.php:137` | pasa |
| Un panel vacío | A1 | `tests/behat/dashboard.feature:12` | pasa |
| Una búsqueda sin resultados ofrece quitarla | A2 | `tests/behat/dashboard.feature:29` | pasa |
| Sin prueba automática | A3 |  | sin ejecutar |
