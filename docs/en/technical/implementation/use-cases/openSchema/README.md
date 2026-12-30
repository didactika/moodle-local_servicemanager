---
id: UC-007
name: openSchema
title: Open a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Open a schema — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openSchema/README.md) | [Analysis](../../../analysis/use-cases/openSchema/README.md) | [Design](../../../design/use-cases/openSchema/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openSchema/README.md#tests) |

Design: [README](../../../design/use-cases/openSchema/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/view.php` | page | `pages/view.php:43` | yes |
| `schema_page::for_schema` | method | `classes/output/schema_page.php:67` | yes |
| `health_page::summary` | method | `classes/output/health_page.php:147` | yes |
| `validation_store::describe` | method | `classes/schema/validation_store.php:104` | yes |
| `token_manager::describe_expiry` | method | `classes/automation/token_manager.php:113` | yes |
| `manager::is_enabled` | method | `classes/schema/manager.php:245` | yes |
| `get_schema::execute` | web service | `classes/external/get_schema.php:53` | yes |
| `FunctionsPanel` | React component | `js/esm/src/components/schema/FunctionsPanel.tsx:28` | yes |
| `ValidationPanel` | React component | `js/esm/src/components/schema/ValidationPanel.tsx:21` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| An imported schema is opened | main flow | `tests/behat/import.feature:27` | passing |
| A schema is read | main flow | `tests/manager_test.php:121` | passing |
| A long list of capabilities opens in a window | main flow | `tests/behat/schema_actions.feature:38` | passing |
| A schema that failed is marked, filtered and explained | main flow | `tests/behat/dashboard.feature:58` | passing |
| A schema without a service keeps its state | RN-014 | `tests/service_state_test.php:85` | passing |
| No automated test | A1, A2 |  | not run |
