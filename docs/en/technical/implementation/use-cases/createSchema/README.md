---
id: UC-001
name: createSchema
title: Create a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Create a schema — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createSchema/README.md) | [Analysis](../../../analysis/use-cases/createSchema/README.md) | [Design](../../../design/use-cases/createSchema/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/createSchema/README.md#tests) |

Design: [README](../../../design/use-cases/createSchema/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/create.php` | page | `pages/create.php:38` | yes |
| `guided_schema_form::validation` | form | `classes/form/guided_schema_form.php:377` | yes |
| `create_schema_form::validation` | form | `classes/form/create_schema_form.php:67` | yes |
| `create_schema::execute` | web service | `classes/external/create_schema.php:58` | yes |
| `get_suggestions::execute` | web service | `classes/external/get_suggestions.php:54` | yes |
| `manager::store_new_schema` | method | `classes/schema/manager.php:278` | yes |
| `validator::validate` | method | `classes/schema/validator.php:53` | yes |
| `provisioner::provision` | method | `classes/schema/provisioner.php:81` | yes |
| `history_manager::save_version` | method | `classes/schema/history_manager.php:40` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A schema creates its user, role, service and token | main flow | `tests/manager_test.php:54` | passing |
| Creating a schema announces the events of Moodle | main flow | `tests/manager_test.php:76` | passing |
| A schema is created without a token | main flow | `tests/manager_test.php:104` | passing |
| The guided form creates a schema | main flow | `tests/behat/create.feature:13` | passing |
| The functions are suggested while typing | main flow | `tests/behat/create.feature:93` | passing |
| The web service answers with the strings of the plugin | main flow | `tests/external_crud_test.php:66` | passing |
| A new schema starts at the first version | RN-004 | `tests/version_resolver_test.php:119` | passing |
| The guided form passes what was filled in to the YAML editor | A1 | `tests/behat/create.feature:41` | passing |
| A schema is created by writing its YAML | A1 | `tests/behat/create.feature:69` | passing |
| The form says when the ID is taken | A2, RN-001 | `tests/behat/create.feature:32` | passing |
| A YAML that is not a schema is refused | A2 | `tests/behat/create.feature:86` | passing |
| A role that does not exist is an error; an unknown capability only warns | A2, A4 | `tests/role_settings_test.php:94` | passing |
| No automated test | A3, A5 |  | not run |
