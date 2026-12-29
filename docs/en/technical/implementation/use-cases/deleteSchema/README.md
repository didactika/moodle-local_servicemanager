---
id: UC-009
name: deleteSchema
title: Delete a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Delete a schema — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteSchema/README.md) | [Analysis](../../../analysis/use-cases/deleteSchema/README.md) | [Design](../../../design/use-cases/deleteSchema/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/deleteSchema/README.md#tests) |

Design: [README](../../../design/use-cases/deleteSchema/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `pages/delete.php` | page | `pages/delete.php:56` | yes |
| `pages/bulk_action.php` | page | `pages/bulk_action.php:74` | yes |
| `delete_schema::execute` | web service | `classes/external/delete_schema.php:52` | yes |
| `manager::delete_schema` | method | `classes/schema/manager.php:112` | yes |
| `provisioner::deprovision` | method | `classes/schema/provisioner.php:204` | yes |
| `xmldb_local_servicemanager_uninstall` | function | `db/uninstall.php:24` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| A schema is deleted with what it created | main flow | `tests/manager_test.php:158` | passing |
| The role is deleted | main flow | `tests/role_manager_test.php:166` | passing |
| The user is deleted | main flow | `tests/user_manager_test.php:118` | passing |
| The service is deleted | main flow | `tests/service_manager_test.php:131` | passing |
| Deleting the chosen schemas asks first | A1, A2 | `tests/behat/dashboard.feature:95` | passing |
| Deleting a schema that does not exist is refused | A3 | `tests/external_crud_test.php:88` | passing |
| Each real change is logged once | RN-021 | `tests/events_test.php:69` | passing |
