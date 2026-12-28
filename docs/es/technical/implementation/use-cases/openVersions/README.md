---
id: UC-013
name: openVersions
title: Abrir el historial de versiones
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Abrir el historial de versiones — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openVersions/README.md) | [Análisis](../../../analysis/use-cases/openVersions/README.md) | [Diseño](../../../design/use-cases/openVersions/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/openVersions/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/openVersions/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/history.php` | página | `pages/history.php:33` | sí |
| `version_rows::describe` | método | `classes/output/version_rows.php:39` | sí |
| `version_rows::author` | método | `classes/output/version_rows.php:73` | sí |
| `history_manager::list_versions` | método | `classes/schema/history_manager.php:95` | sí |
| `get_version::execute` | servicio web | `classes/external/get_version.php:54` | sí |
| `getVersionYaml` | módulo de servicio | `js/esm/src/services/api.ts:30` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El historial enumera las versiones y señala la actual | flujo principal | `tests/behat/compare.feature:13` | pasa |
| Se enumera una versión cuyo autor ya no existe | A1 | `tests/external_actions_test.php:143` | pasa |
| Sin prueba automática | A2, A3 |  | sin ejecutar |
