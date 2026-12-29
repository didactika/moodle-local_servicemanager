---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Domain model

## Purpose

A Moodle site gives web services to the systems around it. By hand, each one is a user, a role, a list of capabilities, an external service and a token. Web Service Manager names that whole as one schema, creates its parts and keeps them equal to what the schema says. This model names the concepts behind that; the words are in the [glossary](./glossary.md).

## Hierarchy of entities

The vertical position of an entity expresses its importance to the project objective. It is not UML inheritance or composition.

| Level | Meaning | Entities | Why they are here |
| --- | --- | --- | --- |
| 1 | Core: the project cannot exist without them | Schema | The plugin exists to turn a description into a service and to keep both equal. |
| 2 | Structural: depend directly on the core | SchemaVersion, ServiceUser, ServiceRole, ExternalService, Token | What a schema creates in Moodle, and the versions it has had. |
| 3 | Detail: qualify or specialise level 2 | WebServiceFunction, Capability, RoleSettings, AdditionalUser, HealthLog | They say what the service offers, what its role may do, who else uses it and how it has been. |
| 4 | Support: catalogues, audit, configuration | SiteSettings, WebServiceState, ExchangeFile | They set what the site keeps, whether it answers, and carry schemas between sites. |

## Diagrams

![Domain model](./domain-model.svg)

![Simplified domain model](./domain-model-simple.svg)

## Entity dictionary

| Entity | Level | Definition | Key attributes | Omitted attributes and why |
| --- | --- | --- | --- | --- |
| Schema | 1 | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. | `schema_id`, `name`, `version`, `enabled`, `status` | Description, maintainer, hash, dates and links to what it created: in the [data model](../design/data-model/data-model.svg). |
| SchemaVersion | 2 | The YAML of a schema as it was at one moment, with who saved it and why. | `version`, `change_reason`, `changedby`, `timecreated` | Hash: only to compare. |
| ServiceUser | 2 | The user of Moodle with which the consumer calls. | `username` (`ws.{id}`), `suspended` | The rest belongs to the `user` table of Moodle. |
| ServiceRole | 2 | The role of that user, only with the capabilities its functions need and the extra ones. | `shortname` (`ws_{id}`) | The rest belongs to the `role` table of Moodle. |
| ExternalService | 2 | The external service of Moodle with the functions the consumer may call and the users authorised on it. | `shortname` (`ws_{id}`), `enabled`, `downloadfiles`, `uploadfiles` | The rest belongs to the `external_services` table of Moodle. |
| Token | 2 | The secret that the consumer sends with each call. | `token`, `lastaccess` | The rest belongs to the `external_tokens` table of Moodle. |
| WebServiceFunction | 3 | A function of the web services of Moodle that a schema lists: critical when the consumer cannot work without it. | `name`, `critical` | None. |
| Capability | 3 | A capability given to the role: one that a function declares, or an extra one. | `name` | None. |
| RoleSettings | 3 | What the `role` section says: where the role is assigned, what it prevents and prohibits, and the roles it may assign, override, switch to and see. | `context_levels`, `prevent`, `prohibit`, `allow_assign`, `allow_override`, `allow_switch`, `allow_view` | None. |
| AdditionalUser | 3 | The address of a person of the site who may also use the service. | `email` | None. |
| HealthLog | 3 | The result of one check of a schema. | `status`, `message`, `details`, `timecreated` | None. |
| SiteSettings | 4 | The settings of the plugin: who is told, whether the schemas are checked, and how long checks and versions are kept. | `notification_level`, `healthcheck_enabled`, `cleanup_retention_days`, `version_retention_max` | The other four: in the [project configuration](../design/project-configuration.md). |
| WebServiceState | 4 | Whether the web services of the site are on and which protocols answer. | `enablewebservices`, `webserviceprotocols` | They are settings of Moodle, not a table of the plugin. |
| ExchangeFile | 4 | The YAML file, or the ZIP with several, that carries schemas between sites. | `schemas` | `manifest.json` of the ZIP: the import does not read it. |

## Business rules

| ID | Rule | Entities | Source |
| --- | --- | --- | --- |
| RN-001 | The ID and the name of a schema are unique, because the names of its user, its role and its service come from them. | Schema | `classes/schema/validator.php:88` |
| RN-002 | A critical function that the site does not have, a function listed twice and a role that does not exist are errors: the schema is not saved. An optional function, a plugin, a capability or an additional user that is not found only warns. | WebServiceFunction, Capability, RoleSettings, AdditionalUser | `classes/schema/validator.php:136`, `classes/schema/validator.php:173` |
| RN-003 | Everything a new schema creates is removed when any part fails. | ServiceUser, ServiceRole, ExternalService, Token | `classes/schema/provisioner.php:81`, `classes/schema/provisioner.php:222` |
| RN-004 | A change of the definition is a new version: the one written when it was never used and is not lower than the latest; otherwise the latest with its last number raised by one. A change of only the name, the maintainer or the description keeps the version. A schema without a version starts at 1.0.0. | SchemaVersion | `classes/schema/version_resolver.php:94`, `classes/schema/version_resolver.php:53` |
| RN-005 | The ID of a schema never changes. | Schema | `classes/schema/manager.php:347` |
| RN-006 | A rollback that succeeds keeps the state it leaves, unless that state is the newest version of the history. | SchemaVersion | `classes/schema/history_manager.php:148` |
| RN-007 | Only a rollback takes a schema to a lower version. | Schema, SchemaVersion | `classes/schema/version_policy.php:53`, `classes/schema/version_policy.php:41` |
| RN-008 | A schema takes the worst status of its functions, its user, its service and its token: healthy, warning or critical. | Schema, HealthLog | `classes/health/inspector.php:129` |
| RN-009 | Disabling a schema disables its service and suspends its user; nothing is deleted, and the schema is not checked while it is disabled. | Schema, ServiceUser, ExternalService | `classes/schema/provisioner.php:242`, `classes/task/health_check.php:48` |
| RN-010 | The web services of the site and their protocols are changed only by whoever has `moodle/site:config`, and each change is in the log of the configuration of Moodle. | WebServiceState | `classes/external/set_web_services.php:67`, `classes/local/web_services.php:38` |
| RN-011 | A search finds the schemas that have every word in their name, ID or version. The statuses, the state and the period of the last change narrow it further. | Schema | `amd/src/listing.js:91` |
| RN-012 | The additional users are authorised on the service. Whoever is removed from the list loses it, also with an import or a rollback; whoever was authorised by hand in Moodle keeps it, and so does the service user. | AdditionalUser, ExternalService | `classes/schema/provisioner.php:179`, `classes/automation/service_manager.php:168` |
| RN-013 | A token is shown once, to whoever made it. A new token invalidates the previous one at once. An import never makes one. | Token | `classes/automation/token_manager.php:73`, `classes/cache_provider.php:35` |
| RN-014 | A schema is enabled or disabled as its service is in Moodle. | Schema, ExternalService | `classes/schema/manager.php:245`, `classes/schema/manager.php:258` |
| RN-015 | With the level **Critical** the report is sent only when a schema is critical, with everything that was found; with **Warning**, when there is anything to say; with **All**, always. | HealthLog, SiteSettings | `classes/task/health_check.php:114` |
| RN-016 | **Rename** adds `.imported` to the ID, then `.imported1`, `.imported2`, until it is free. The name gets `(imported)`, then `(imported 2)`, only when it is taken. | ExchangeFile, Schema | `classes/schema/importer.php:272`, `classes/schema/importer.php:206` |
| RN-017 | The checks are kept for 30 days and each schema keeps its 10 newest versions, unless the settings say otherwise or turn the cleanup off. | HealthLog, SchemaVersion, SiteSettings | `classes/task/cleanup_logs.php:41`, `classes/task/version_cleanup_task.php:41` |
| RN-018 | The role has the capabilities that its functions declare, the extra ones, and `webservice/rest:use` and `webservice/soap:use`. | ServiceRole, Capability | `classes/schema/provisioner.php:420` |
| RN-019 | An ID has only letters, digits and dots, and at most 50 characters. | Schema | `classes/schema/yaml_parser.php:92` |
| RN-020 | The user of a schema is `ws.{id}`; its role and its service are `ws_{id}`, with the dots changed to underscores. | ServiceUser, ServiceRole, ExternalService | `classes/automation/user_manager.php:41`, `classes/schema/yaml_parser.php:102` |
| RN-021 | What is done to a schema and to its token is written to the log of the site, once for each real change, with who did it, the ID of the schema and its version; never a token or an address. | Schema, Token | `classes/event/schema_event.php:29`, `classes/schema/manager.php:126` |
| RN-022 | A token expires only when the site sets a lifetime, which applies to those made from then on. The check warns in its last 14 days and is critical once it has expired. | Token, SiteSettings | `classes/automation/token_manager.php:39`, `classes/health/inspector.php:309` |
| RN-023 | The nightly validation keeps the last result of each schema and sends a notice when its errors are new or different, not while they stay the same. Saving or deleting the schema clears the result. | Schema | `classes/schema/validation_store.php:39`, `classes/task/scheduled_validation_task.php:41` |
| RN-024 | A request to delete the data of a person takes their address out of the definitions and of every version, without changing the rest, and takes away their authorisation on the services. A definition that cannot be read is not rewritten. | AdditionalUser, SchemaVersion | `classes/privacy/provider.php:317`, `classes/schema/additional_users_eraser.php:53` |

## Lifecycles

![Lifecycle of a schema](./entity-states/entity-states.svg)
