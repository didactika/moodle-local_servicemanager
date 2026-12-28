---
id: UC-016
name: openHealthChecks
title: Open the health checks of a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Open the health checks of a schema — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openHealthChecks/README.md) | [Analysis](../../../analysis/use-cases/openHealthChecks/README.md) | [Design](../../../design/use-cases/openHealthChecks/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openHealthChecks/README.md#tests) |

Design: [README](../../../design/use-cases/openHealthChecks/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/health.php` | page | `pages/health.php:35` | yes |
| `health_page` | class | `classes/output/health_page.php:63` | yes |
| `health_page::counts` | method | `classes/output/health_page.php:193` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The page of a schema sums the checks up and leads to all | main flow | `tests/behat/health.feature:12` | passing |
| The checks are shown a page at a time | main flow | `tests/health_page_test.php:75` | passing |
| The checks are narrowed to one status | main flow | `tests/health_page_test.php:98` | passing |
| The findings of a check are apart | main flow | `tests/health_page_test.php:131` | passing |
| A schema that was never checked says so | A1 | `tests/behat/health.feature:34` | passing |
| What cannot be asked for falls back | A3 | `tests/health_page_test.php:116` | passing |
| No automated test | A2 |  | not run |
