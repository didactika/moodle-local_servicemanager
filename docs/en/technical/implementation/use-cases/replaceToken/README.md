---
id: UC-012
name: replaceToken
title: Make or replace a token
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Make or replace a token — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/replaceToken/README.md) | [Analysis](../../../analysis/use-cases/replaceToken/README.md) | [Design](../../../design/use-cases/replaceToken/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/replaceToken/README.md#tests) |

Design: [README](../../../design/use-cases/replaceToken/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `regenerate_token::execute` | web service | `classes/external/regenerate_token.php:52` | yes |
| `pages/regenerate_token.php` | page | `pages/regenerate_token.php:59` | yes |
| `token_manager::regenerate_token` | method | `classes/automation/token_manager.php:73` | yes |
| `token_manager::generate_token` | method | `classes/automation/token_manager.php:39` | yes |
| `token_manager::describe_expiry` | method | `classes/automation/token_manager.php:113` | yes |
| `regenerateToken` | service module | `js/esm/src/services/api.ts:95` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A token is made and replaced | main flow, RN-013 | `tests/external_actions_test.php:102` | passing |
| A token is made after a confirmation and shown next to the button | main flow | `tests/behat/schema_actions.feature:28` | passing |
| A schema that does not exist is refused | A2 | `tests/external_actions_test.php:132` | passing |
| A token does not expire by default | RN-022 | `tests/token_expiry_test.php:50` | passing |
| The lifetime applies to new tokens | RN-022 | `tests/token_expiry_test.php:65` | passing |
| Each real change is logged once | RN-021 | `tests/events_test.php:69` | passing |
| No automated test | A1 |  | not run |
