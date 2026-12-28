---
id: MAP
status: draft
origin: code
sourceOfTruth: code
---

# Code map

| Model element | Kind | Code location | Verified |
| --- | --- | --- | --- |
| Schema | entity | `classes/schema/schema_definition.php:34` | yes |
| SchemaVersion | entity | `classes/schema/history_manager.php:27` | yes |
| ServiceUser | entity | `classes/automation/user_manager.php:28` | yes |
| ServiceRole | entity | `classes/automation/role_manager.php:28` | yes |
| ExternalService | entity | `classes/automation/service_manager.php:28` | yes |
| Token | entity | `classes/automation/token_manager.php:28` | yes |
| WebServiceFunction | entity | `classes/automation/capability_calculator.php:81` | yes |
| Capability | entity | `classes/automation/capability_calculator.php:28` | yes |
| RoleSettings | entity | `classes/automation/role_settings.php:31` | yes |
| AdditionalUser | entity | `classes/schema/schema_extractor.php:91` | yes |
| HealthLog | entity | `classes/task/health_check.php:136` | yes |
| SiteSettings | entity | `settings.php:68` | yes |
| WebServiceState | entity | `classes/output/ws_status.php:27` | yes |
| ExchangeFile | entity | `pages/export.php:96` | yes |
| SchemaController | class | `classes/schema/manager.php:31` | yes |
| SchemaVersionController | class | `classes/schema/history_manager.php:27` | yes |
| ExternalServiceController | class | `classes/schema/provisioner.php:40` | yes |
| TokenController | class | `classes/automation/token_manager.php:28` | yes |
| WebServiceFunctionController | class | `classes/schema/validator.php:31` | yes |
| HealthLogController | class | `classes/output/health_page.php:33` | yes |
| WebServiceStateController | class | `classes/local/web_services.php:30` | yes |
| ExchangeFileController | class | `classes/schema/importer.php:28` | yes |
| CheckHealthController | class | `classes/task/health_check.php:35` | yes |
| DeleteOldChecksController | class | `classes/task/cleanup_logs.php:28` | yes |
| DeleteOldVersionsController | class | `classes/task/version_cleanup_task.php:28` | yes |
| ValidateSchemasController | class | `classes/task/scheduled_validation_task.php:28` | yes |
| Checks of a schema | class | `classes/schema/validator.php:31` | yes |
| Reader of the YAML | class | `classes/schema/yaml_parser.php:31` | yes |
| Writer of the YAML | class | `classes/schema/schema_builder.php:30` | yes |
| Version of a change | class | `classes/schema/version_resolver.php:31` | yes |
| Changes between two versions | class | `classes/schema/version_summary.php:28` | yes |
| Lines of two versions | class | `classes/schema/line_diff.php:30` | yes |
| Check of a schema | class | `classes/health/inspector.php:40` | yes |
| Report by mail | class | `classes/notification/manager.php:28` | yes |
| Suggestions of the form | class | `classes/schema/suggester.php:29` | yes |
| Personal data | class | `classes/privacy/provider.php:45` | yes |
| `local_servicemanager_schemas` | table | `db/install.xml:4` | yes |
| `local_servicemanager_logs` | table | `db/install.xml:32` | yes |
| `local_servicemanager_history` | table | `db/install.xml:49` | yes |
| Dashboard, in the browser | module | `js/esm/src/Dashboard.tsx:58` | yes |
| Page of a schema, in the browser | module | `js/esm/src/SchemaDetail.tsx:35` | yes |
| History, in the browser | module | `js/esm/src/History.tsx:39` | yes |
| Comparison, in the browser | module | `js/esm/src/Compare.tsx:25` | yes |
| Suggestions, in the browser | module | `amd/src/suggest.js:51` | yes |
| Lists, in the browser | module | `js/esm/src/lib/listing.ts:115` | yes |
