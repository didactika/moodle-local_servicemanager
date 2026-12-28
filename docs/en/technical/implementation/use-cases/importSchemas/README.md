---
id: UC-010
name: importSchemas
title: Import schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Import schemas — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/importSchemas/README.md) | [Analysis](../../../analysis/use-cases/importSchemas/README.md) | [Design](../../../design/use-cases/importSchemas/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/importSchemas/README.md#tests) |

Design: [README](../../../design/use-cases/importSchemas/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/import.php` | page | `pages/import.php:106` | yes |
| `import_schema_form` | form | `classes/form/import_schema_form.php:35` | yes |
| `importer::import_single` | method | `classes/schema/importer.php:76` | yes |
| `importer::resolve_conflict` | method | `classes/schema/importer.php:165` | yes |
| `importer::with_free_name` | method | `classes/schema/importer.php:206` | yes |
| `import_result_page` | class | `classes/output/import_result_page.php:31` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A valid YAML file is imported | main flow | `tests/behat/import.feature:12` | passing |
| Importing without a file asks for it | A1 | `tests/behat/import.feature:21` | passing |
| Rename takes a free name | A4, RN-016 | `tests/manager_test.php:238` | passing |
| Rename keeps a free name | A4, RN-016 | `tests/manager_test.php:257` | passing |
| Rename writes a quoted name again | A4, RN-016 | `tests/manager_test.php:273` | passing |
| No automated test | A2, A3, A5 |  | not run |
