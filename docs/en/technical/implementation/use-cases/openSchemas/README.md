---
id: UC-006
name: openSchemas
title: Open the dashboard of schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Open the dashboard of schemas — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openSchemas/README.md) | [Analysis](../../../analysis/use-cases/openSchemas/README.md) | [Design](../../../design/use-cases/openSchemas/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openSchemas/README.md#tests) |

Design: [README](../../../design/use-cases/openSchemas/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/dashboard.php` | page | `pages/dashboard.php:31` | yes |
| `dashboard_page` | class | `classes/output/dashboard_page.php:60` | yes |
| `ws_status::describe` | method | `classes/output/ws_status.php:44` | yes |
| `validation_store::worst` | method | `classes/schema/validation_store.php:135` | yes |
| `manager::service_states` | method | `classes/schema/manager.php:224` | yes |
| `get_schemas::execute` | web service | `classes/external/get_schemas.php:51` | yes |
| `Dashboard` | React component | `js/esm/src/Dashboard.tsx:66` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The summary says how healthy the schemas are | main flow | `tests/behat/dashboard.feature:20` | passing |
| Typing in the search leaves the schemas that match | main flow, RN-011 | `tests/behat/dashboard.feature:37` | passing |
| The status is chosen in its menu | main flow, RN-011 | `tests/behat/dashboard.feature:48` | passing |
| A schema that failed is marked, filtered and explained | main flow | `tests/behat/dashboard.feature:58` | passing |
| The state shown is that of the service | RN-014 | `tests/service_state_test.php:62` | passing |
| Every schema is read | main flow | `tests/manager_test.php:137` | passing |
| An empty dashboard | A1 | `tests/behat/dashboard.feature:12` | passing |
| A search that finds nothing offers to clear it | A2 | `tests/behat/dashboard.feature:29` | passing |
| No automated test | A3 |  | not run |
