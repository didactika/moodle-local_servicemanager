---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements catalogue

## Functional

| ID | Requirement | Priority | Origin | Confirmed by | Use cases |
| --- | --- | --- | --- | --- | --- |
| RF-001 | A maintainer creates a service from a schema, written in a guided form or in YAML: its user, its role, its external service and, when asked for, its token. | Must | `classes/schema/manager.php:76` | Product owner | UC-001 |
| RF-002 | A maintainer changes a schema, and what it created is brought in line; each version is kept. | Must | `classes/schema/manager.php:88`, `classes/schema/provisioner.php:140` | Product owner | UC-002 |
| RF-003 | A maintainer returns a schema to an earlier version. | Should | `classes/schema/history_manager.php:148` | Product owner | UC-003 |
| RF-004 | The plugin checks every day that what each enabled schema created is still there and works, keeps the result and reports it. | Must | `classes/task/health_check.php:48`, `pages/health.php:35` | Product owner | UC-004, UC-016 |
| RF-005 | Schemas are enabled, disabled, deleted, imported and exported, one or several at once. | Must | `classes/external/set_enabled.php:57`, `classes/schema/importer.php:76`, `pages/bulk_action.php:29` | Product owner | UC-008, UC-009, UC-010, UC-011 |
| RF-006 | A maintainer goes through the versions of a schema, opens one and compares two, by what changed and line by line. | Should | `classes/schema/version_summary.php:40`, `classes/schema/line_diff.php:42` | Product owner | UC-013, UC-014, UC-015 |
| RF-007 | A script reads, creates, changes and deletes schemas with the web services of the plugin. | Could | `db/services.php:119` | Product owner | UC-001, UC-002, UC-006, UC-007, UC-009 |
| RF-008 | An administrator turns the web services of the site, and each protocol, on or off from the dashboard. | Should | `classes/external/set_web_services.php:67` | Product owner | UC-005 |
| RF-009 | The schemas are listed, searched and filtered, and each one has a page with what it says and what it created. | Must | `classes/output/dashboard_page.php:33`, `classes/output/schema_page.php:73` | Product owner | UC-006, UC-007 |
| RF-010 | A maintainer makes or replaces the token of a schema. A site may set how long new tokens last. | Must | `classes/external/regenerate_token.php:56` | Product owner | UC-012 |
| RF-011 | A schema follows the state that its service is given in the administration of Moodle. | Should | `classes/observer.php:35` | Product owner | UC-017 |
| RF-012 | Old checks and old versions are deleted by themselves. | Should | `classes/task/cleanup_logs.php:41`, `classes/task/version_cleanup_task.php:41` | Product owner | UC-018, UC-019 |
| RF-013 | The stored schemas are validated every night against what the site has; the result is kept, shown on the pages and sent when a schema fails in a new way. | Could | `classes/task/scheduled_validation_task.php:41` | Product owner | UC-020 |
| RF-014 | The reference of the YAML is in the plugin, with an example to download. | Could | `classes/output/documentation_page.php:27`, `pages/download_example.php:32` | Product owner | UC-021 |

## Non-functional

| ID | Quality attribute | Requirement | Measure | Priority |
| --- | --- | --- | --- | --- |
| RNF-001 | Security | Each consumer reaches only what its schema says, with a user, a role and a service of its own. | 1 user, 1 role and 1 service for each schema (`classes/schema/provisioner.php:81`). | Must |
| RNF-002 | Integrity | Creating a service is all or nothing (RN-003). | 0 resources left after a failure (`classes/schema/provisioner.php:222`); 0 automated tests cover it. | Must |
| RNF-003 | Security | Reading and changing schemas need capabilities of their own; that of changing them belongs to no role by default. | 11 of the 11 web service functions check a capability. | Must |
| RNF-004 | Privacy | The plugin declares, exports and deletes the personal data it keeps, including the address of a person in the definitions and in every version (RN-024). | 3 tables declared (`classes/privacy/provider.php:60`); 7 automated tests cover the provider (`tests/privacy_provider_test.php`). | Must |
| RNF-005 | Compatibility | The plugin works on Moodle 4.0 to 5.2, on PostgreSQL and MariaDB. | 20 automated test jobs pass on Moodle 4.0, 4.1, 4.5 and 5.2, with PHP 7.4 to 8.4. | Must |
| RNF-006 | Localisation | Every text of the interface is translated to English, Spanish, Portuguese, Italian and French. | 5 languages with 520 texts each. | Should |

## Business rules

The rules are in the [domain model](../domain/README.md); each use case repeats the ones it applies.
