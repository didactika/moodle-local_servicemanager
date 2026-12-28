---
id: UC-015
name: compareVersions
title: Compare two versions
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Compare two versions — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/compareVersions/README.md) | [Analysis](../../../analysis/use-cases/compareVersions/README.md) | [Design](../../../design/use-cases/compareVersions/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/compareVersions/README.md#tests) |

Design: [README](../../../design/use-cases/compareVersions/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/compare.php` | page | `pages/compare.php:36` | yes |
| `compare_page` | class | `classes/output/compare_page.php:75` | yes |
| `version_summary::changes` | method | `classes/schema/version_summary.php:40` | yes |
| `line_diff::rows` | method | `classes/schema/line_diff.php:42` | yes |
| `Compare` | React component | `js/esm/src/Compare.tsx:25` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Two versions are compared in terms of the schema | main flow | `tests/behat/compare.feature:20` | passing |
| The view shows only the changes or every line | main flow | `tests/behat/compare.feature:31` | passing |
| The arrows go through the changes | main flow | `tests/behat/compare.feature:42` | passing |
| The changes are named | main flow | `tests/version_summary_test.php:47` | passing |
| The changes of the role are named | main flow | `tests/version_summary_test.php:75` | passing |
| An added line does not shift the rest | main flow | `tests/line_diff_test.php:33` | passing |
| The comparison needs two versions | A1 | `tests/behat/compare.feature:56` | passing |
| Equal versions have no changes | A2 | `tests/version_summary_test.php:95` | passing |
| Equal texts have no differences | A2 | `tests/line_diff_test.php:59` | passing |
| No automated test | A3 |  | not run |
