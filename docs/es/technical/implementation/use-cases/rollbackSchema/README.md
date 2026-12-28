---
id: UC-003
name: rollbackSchema
title: Revertir a una versión anterior
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Revertir a una versión anterior — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/rollbackSchema/README.md) | [Análisis](../../../analysis/use-cases/rollbackSchema/README.md) | [Diseño](../../../design/use-cases/rollbackSchema/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/rollbackSchema/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/rollbackSchema/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `rollback_schema::execute` | servicio web | `classes/external/rollback_schema.php:56` | sí |
| `pages/history.php` | página | `pages/history.php:67` | sí |
| `history_manager::rollback` | método | `classes/schema/history_manager.php:148` | sí |
| `manager::restore_schema` | método | `classes/schema/manager.php:102` | sí |
| `version_policy::check_rollback` | método | `classes/schema/version_policy.php:53` | sí |
| `provisioner::reconcile` | método | `classes/schema/provisioner.php:140` | sí |
| `confirmRollback` | componente React | `js/esm/src/History.tsx:73` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un esquema se revierte y se devuelve el historial | flujo principal | `tests/external_actions_test.php:66` | pasa |
| Revertir pregunta y cambia el historial en su sitio | flujo principal | `tests/behat/compare.feature:65` | pasa |
| Una reversión puede ir a una versión inferior | RN-007 | `tests/manager_update_test.php:172` | pasa |
| Una reversión restaura los usuarios adicionales | RN-012 | `tests/manager_update_test.php:602` | pasa |
| Se rechaza una versión de otro esquema | A2 | `tests/external_actions_test.php:90` | pasa |
| Sin prueba automática | A1, A3 |  | sin ejecutar |
