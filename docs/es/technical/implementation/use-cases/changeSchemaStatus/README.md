---
id: UC-008
name: changeSchemaStatus
title: Activar o desactivar un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Activar o desactivar un esquema — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeSchemaStatus/README.md) | [Análisis](../../../analysis/use-cases/changeSchemaStatus/README.md) | [Diseño](../../../design/use-cases/changeSchemaStatus/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/changeSchemaStatus/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/changeSchemaStatus/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `set_enabled::execute` | servicio web | `classes/external/set_enabled.php:53` | sí |
| `pages/bulk_action.php` | página | `pages/bulk_action.php:30` | sí |
| `manager::set_enabled` | método | `classes/schema/manager.php:191` | sí |
| `provisioner::set_enabled` | método | `classes/schema/provisioner.php:230` | sí |
| `setSchemaEnabled` | módulo de servicio | `js/esm/src/services/api.ts:42` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un esquema se desactiva y se activa con su servicio web | flujo principal | `tests/external_actions_test.php:52` | pasa |
| Desactivar un esquema actualiza su página | flujo principal | `tests/behat/schema_actions.feature:12` | pasa |
| El servicio y el usuario siguen al esquema | RN-009 | `tests/manager_test.php:176` | pasa |
| Elegir un esquema muestra las acciones sobre él | A1 | `tests/behat/dashboard.feature:58` | pasa |
| Se rechaza a quien no puede gestionar esquemas | A2 | `tests/external_actions_test.php:120` | pasa |
