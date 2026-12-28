---
id: UC-007
name: openSchema
title: Abrir un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Abrir un esquema — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openSchema/README.md) | [Análisis](../../../analysis/use-cases/openSchema/README.md) | [Diseño](../../../design/use-cases/openSchema/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openSchema/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openSchema/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/view.php` | página | `pages/view.php:45` | sí |
| `schema_page::for_schema` | método | `classes/output/schema_page.php:71` | sí |
| `health_page::summary` | método | `classes/output/health_page.php:155` | sí |
| `manager::is_enabled` | método | `classes/schema/manager.php:232` | sí |
| `get_schema::execute` | servicio web | `classes/external/get_schema.php:56` | sí |
| `showCapabilities` | módulo AMD | `amd/src/schema.js:39` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Se abre un esquema importado | flujo principal | `tests/behat/import.feature:27` | pasa |
| Se lee un esquema | flujo principal | `tests/manager_test.php:124` | pasa |
| Una lista larga de capacidades se abre en una ventana | flujo principal | `tests/behat/schema_actions.feature:38` | pasa |
| Un esquema sin servicio mantiene su estado | RN-014 | `tests/service_state_test.php:86` | pasa |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
