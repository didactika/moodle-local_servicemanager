---
id: UC-012
name: replaceToken
title: Crear o sustituir un token
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Crear o sustituir un token — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/replaceToken/README.md) | [Análisis](../../../analysis/use-cases/replaceToken/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/replaceToken/README.md) | [Pruebas](../../../implementation/use-cases/replaceToken/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/replaceToken/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `regenerate_token::execute` | servicio web | `classes/external/regenerate_token.php:52` |
| `pages/regenerate_token.php` | página | `pages/regenerate_token.php:59` |
| `token_manager::regenerate_token` | método | `classes/automation/token_manager.php:73` |
| `token_manager::generate_token` | método | `classes/automation/token_manager.php:39` |
| `token_manager::describe_expiry` | método | `classes/automation/token_manager.php:113` |
| `token_created` | evento | `classes/event/token_created.php:27` |
| `token_replaced` | evento | `classes/event/token_replaced.php:27` |
| `regenerateToken` | módulo de servicio | `js/esm/src/services/api.ts:95` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_servicemanager_regenerate_token` | `id` | `id`, `token`, `validuntil` (0 si no caduca), `expires` | `schema_not_found`; falta la capacidad |
| `pages/regenerate_token.php` | `id`, `confirm`, `sesskey` | la página del esquema, con el token una vez; es la vía sin scripts | `schema_not_found` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `external_tokens` | creación y eliminación |
| `local_servicemanager_schemas` | actualización |
| ajuste `token_lifetime` | lectura |
| Registro del sitio | creación (`token_created`, `token_replaced`) |
