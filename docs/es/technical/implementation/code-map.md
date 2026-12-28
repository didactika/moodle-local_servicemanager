---
id: MAP
status: draft
origin: code
sourceOfTruth: code
---

# Mapa del código

| Elemento del modelo | Tipo | Ubicación en el código | Verificado |
| --- | --- | --- | --- |
| Schema | entidad | `classes/schema/schema_definition.php:34` | sí |
| SchemaVersion | entidad | `classes/schema/history_manager.php:27` | sí |
| ServiceUser | entidad | `classes/automation/user_manager.php:28` | sí |
| ServiceRole | entidad | `classes/automation/role_manager.php:28` | sí |
| ExternalService | entidad | `classes/automation/service_manager.php:28` | sí |
| Token | entidad | `classes/automation/token_manager.php:28` | sí |
| WebServiceFunction | entidad | `classes/automation/capability_calculator.php:81` | sí |
| Capability | entidad | `classes/automation/capability_calculator.php:28` | sí |
| RoleSettings | entidad | `classes/automation/role_settings.php:31` | sí |
| AdditionalUser | entidad | `classes/schema/schema_extractor.php:91` | sí |
| HealthLog | entidad | `classes/task/health_check.php:136` | sí |
| SiteSettings | entidad | `settings.php:68` | sí |
| WebServiceState | entidad | `classes/output/ws_status.php:27` | sí |
| ExchangeFile | entidad | `pages/export.php:96` | sí |
| SchemaController | clase | `classes/schema/manager.php:31` | sí |
| SchemaVersionController | clase | `classes/schema/history_manager.php:27` | sí |
| ExternalServiceController | clase | `classes/schema/provisioner.php:40` | sí |
| TokenController | clase | `classes/automation/token_manager.php:28` | sí |
| WebServiceFunctionController | clase | `classes/schema/validator.php:31` | sí |
| HealthLogController | clase | `classes/output/health_page.php:33` | sí |
| WebServiceStateController | clase | `classes/local/web_services.php:30` | sí |
| ExchangeFileController | clase | `classes/schema/importer.php:28` | sí |
| CheckHealthController | clase | `classes/task/health_check.php:35` | sí |
| DeleteOldChecksController | clase | `classes/task/cleanup_logs.php:28` | sí |
| DeleteOldVersionsController | clase | `classes/task/version_cleanup_task.php:28` | sí |
| ValidateSchemasController | clase | `classes/task/scheduled_validation_task.php:28` | sí |
| Comprobaciones de un esquema | clase | `classes/schema/validator.php:31` | sí |
| Lector del YAML | clase | `classes/schema/yaml_parser.php:31` | sí |
| Escritor del YAML | clase | `classes/schema/schema_builder.php:30` | sí |
| Versión de un cambio | clase | `classes/schema/version_resolver.php:31` | sí |
| Cambios entre dos versiones | clase | `classes/schema/version_summary.php:28` | sí |
| Líneas de dos versiones | clase | `classes/schema/line_diff.php:30` | sí |
| Comprobación de un esquema | clase | `classes/health/inspector.php:40` | sí |
| Informe por correo | clase | `classes/notification/manager.php:28` | sí |
| Sugerencias del formulario | clase | `classes/schema/suggester.php:29` | sí |
| Datos personales | clase | `classes/privacy/provider.php:41` | sí |
| `local_servicemanager_schemas` | tabla | `db/install.xml:4` | sí |
| `local_servicemanager_logs` | tabla | `db/install.xml:32` | sí |
| `local_servicemanager_history` | tabla | `db/install.xml:49` | sí |
| Panel, en el navegador | módulo | `js/esm/src/Dashboard.tsx:58` | sí |
| Página de un esquema, en el navegador | módulo | `js/esm/src/SchemaDetail.tsx:35` | sí |
| Historial, en el navegador | módulo | `js/esm/src/History.tsx:39` | sí |
| Comparación, en el navegador | módulo | `js/esm/src/Compare.tsx:25` | sí |
| Sugerencias, en el navegador | módulo | `amd/src/suggest.js:51` | sí |
| Listas, en el navegador | módulo | `js/esm/src/lib/listing.ts:115` | sí |
