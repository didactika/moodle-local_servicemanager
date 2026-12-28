---
id: UC-002
name: editSchema
title: Change a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Change a schema — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editSchema/README.md) | [Analysis](../../../analysis/use-cases/editSchema/README.md) | [Design](../../../design/use-cases/editSchema/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/editSchema/README.md#tests) |

Design: [README](../../../design/use-cases/editSchema/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/create.php` | page | `pages/create.php:115` | yes |
| `pages/edit.php` | page | `pages/edit.php:33` | yes |
| `guided_schema_form::values_from_yaml` | form | `classes/form/guided_schema_form.php:287` | yes |
| `update_schema::execute` | web service | `classes/external/update_schema.php:54` | yes |
| `manager::says_the_same` | method | `classes/schema/manager.php:404` | yes |
| `manager::apply_update` | method | `classes/schema/manager.php:310` | yes |
| `version_resolver::resolve` | method | `classes/schema/version_resolver.php:94` | yes |
| `provisioner::reconcile` | method | `classes/schema/provisioner.php:135` | yes |
| `provisioner::deauthorize_removed_users` | method | `classes/schema/provisioner.php:167` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A change of the definition is saved with its version | main flow | `tests/manager_update_test.php:55` | passing |
| Changes are saved from the guided form | main flow | `tests/behat/edit.feature:23` | passing |
| Changes are saved from the YAML editor | main flow | `tests/behat/edit.feature:32` | passing |
| A removed additional user loses the authorisation | RN-012 | `tests/manager_update_test.php:406` | passing |
| The service user keeps it when its address is removed | RN-012 | `tests/manager_update_test.php:429` | passing |
| The reason of a version names the schema | main flow | `tests/manager_update_test.php:469` | passing |
| The ID of a schema cannot be changed | A1, RN-005 | `tests/behat/edit.feature:71` | passing |
| Saving the form untouched is not a change | A2 | `tests/guided_schema_form_test.php:121` | passing |
| A change that keeps the version takes the next one | A3, RN-004 | `tests/manager_update_test.php:115` | passing |
| Changing only the metadata keeps the version | A4, RN-004 | `tests/manager_update_test.php:145` | passing |
| A role and a service that are gone are made again, with the token | A5 | `tests/manager_update_test.php:206` | passing |
| A deleted user is made again | A5 | `tests/manager_update_test.php:259` | passing |
| Cancelling changes nothing | A6 | `tests/behat/edit.feature:89` | passing |
