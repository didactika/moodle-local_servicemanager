---
id: UC-013
name: openVersions
title: Open the version history
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Open the version history — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openVersions/README.md) | [Analysis](../../../analysis/use-cases/openVersions/README.md) | [Design](../../../design/use-cases/openVersions/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openVersions/README.md#tests) |

Design: [README](../../../design/use-cases/openVersions/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/history.php` | page | `pages/history.php:33` | yes |
| `version_rows::describe` | method | `classes/output/version_rows.php:39` | yes |
| `version_rows::author` | method | `classes/output/version_rows.php:73` | yes |
| `history_manager::list_versions` | method | `classes/schema/history_manager.php:95` | yes |
| `get_version::execute` | web service | `classes/external/get_version.php:54` | yes |
| `getVersionYaml` | service module | `js/esm/src/services/api.ts:30` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The history lists the versions and marks the current one | main flow | `tests/behat/compare.feature:13` | passing |
| A version whose author no longer exists is listed | A1 | `tests/external_actions_test.php:143` | passing |
| No automated test | A2, A3 |  | not run |
