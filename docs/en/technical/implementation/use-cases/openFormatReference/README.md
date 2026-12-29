---
id: UC-021
name: openFormatReference
title: Read the reference of the YAML
status: draft
origin: code
sourceOfTruth: code
---

# UC-021 Read the reference of the YAML — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openFormatReference/README.md) | [Analysis](../../../analysis/use-cases/openFormatReference/README.md) | [Design](../../../design/use-cases/openFormatReference/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openFormatReference/README.md#tests) |

Design: [README](../../../design/use-cases/openFormatReference/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/documentation.php` | page | `pages/documentation.php:30` | yes |
| `documentation_page` | class | `classes/output/documentation_page.php:140` | yes |
| `pages/download_example.php` | page | `pages/download_example.php:30` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The reference opens from the documentation menu | main flow | `tests/behat/dashboard.feature:87` | passing |
| The sample schema is valid | main flow | `tests/yaml_parser_test.php:145` | passing |
| No automated test | A1 |  | not run |
