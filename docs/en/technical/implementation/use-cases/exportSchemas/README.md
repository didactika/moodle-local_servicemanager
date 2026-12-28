---
id: UC-011
name: exportSchemas
title: Export schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Export schemas — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/exportSchemas/README.md) | [Analysis](../../../analysis/use-cases/exportSchemas/README.md) | [Design](../../../design/use-cases/exportSchemas/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/exportSchemas/README.md#tests) |

Design: [README](../../../design/use-cases/exportSchemas/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/export.php` | page | `pages/export.php:57` | yes |
| `pages/bulk_action.php` | page | `pages/bulk_action.php:87` | yes |
| `manager::get_all_schemas` | method | `classes/schema/manager.php:156` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| No automated test | main flow, A1, A2, A3 |  | not run |
