---
id: UC-012
name: replaceToken
title: Make or replace a token
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Make or replace a token — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/replaceToken/README.md) | [Analysis](../../../analysis/use-cases/replaceToken/README.md) | **Design** | [Implementation](../../../implementation/use-cases/replaceToken/README.md) | [Tests](../../../implementation/use-cases/replaceToken/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/replaceToken/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `regenerate_token::execute` | web service | `classes/external/regenerate_token.php:52` |
| `pages/regenerate_token.php` | page | `pages/regenerate_token.php:59` |
| `token_manager::regenerate_token` | method | `classes/automation/token_manager.php:73` |
| `token_manager::generate_token` | method | `classes/automation/token_manager.php:39` |
| `token_manager::describe_expiry` | method | `classes/automation/token_manager.php:113` |
| `token_created` | event | `classes/event/token_created.php:27` |
| `token_replaced` | event | `classes/event/token_replaced.php:27` |
| `regenerateToken` | service module | `js/esm/src/services/api.ts:95` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `local_servicemanager_regenerate_token` | `id` | `id`, `token`, `validuntil` (0 when it does not expire), `expires` | `schema_not_found`; no capability |
| `pages/regenerate_token.php` | `id`, `confirm`, `sesskey` | the page of the schema, with the token once; it is the way without scripts | `schema_not_found` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `external_tokens` | create and delete |
| `local_servicemanager_schemas` | update |
| setting `token_lifetime` | read |
| Log of the site | create (`token_created`, `token_replaced`) |
