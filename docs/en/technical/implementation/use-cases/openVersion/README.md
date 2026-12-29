---
id: UC-014
name: openVersion
title: Open a past version
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Open a past version — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openVersion/README.md) | [Analysis](../../../analysis/use-cases/openVersion/README.md) | [Design](../../../design/use-cases/openVersion/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/openVersion/README.md#tests) |

Design: [README](../../../design/use-cases/openVersion/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/view_history.php` | page | `pages/view_history.php:42` | yes |
| `schema_page::for_history` | method | `classes/output/schema_page.php:77` | yes |
| `history_manager::get_version` | method | `classes/schema/history_manager.php:115` | yes |
| `yaml_parser::parse_stored` | method | `classes/schema/yaml_parser.php:55` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Stored YAML with an old indentation is still read | main flow | `tests/yaml_parser_test.php:124` | passing |
| No automated test | A1 |  | not run |
