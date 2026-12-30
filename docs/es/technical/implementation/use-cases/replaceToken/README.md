---
id: UC-012
name: replaceToken
title: Crear o sustituir un token
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Crear o sustituir un token — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/replaceToken/README.md) | [Análisis](../../../analysis/use-cases/replaceToken/README.md) | [Diseño](../../../design/use-cases/replaceToken/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/replaceToken/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/replaceToken/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `regenerate_token::execute` | servicio web | `classes/external/regenerate_token.php:52` | sí |
| `pages/regenerate_token.php` | página | `pages/regenerate_token.php:59` | sí |
| `token_manager::regenerate_token` | método | `classes/automation/token_manager.php:73` | sí |
| `token_manager::generate_token` | método | `classes/automation/token_manager.php:39` | sí |
| `token_manager::describe_expiry` | método | `classes/automation/token_manager.php:113` | sí |
| `regenerateToken` | módulo de servicio | `js/esm/src/services/api.ts:95` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un token se crea y se sustituye | flujo principal, RN-013 | `tests/external_actions_test.php:102` | pasa |
| Un token se crea tras confirmar y se muestra junto al botón | flujo principal | `tests/behat/schema_actions.feature:28` | pasa |
| Se rechaza un esquema que no existe | A2 | `tests/external_actions_test.php:132` | pasa |
| Un token no caduca de entrada | RN-022 | `tests/token_expiry_test.php:50` | pasa |
| La duración se aplica a los tokens nuevos | RN-022 | `tests/token_expiry_test.php:65` | pasa |
| Cada cambio real se registra una vez | RN-021 | `tests/events_test.php:69` | pasa |
| Sin prueba automática | A1 |  | sin ejecutar |
