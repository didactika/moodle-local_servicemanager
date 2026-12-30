---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Design

## Architecture

Web Service Manager is a Moodle local plugin with three layers:

- **Entry points**: the pages of `pages/`, eleven web service functions, three forms, four scheduled tasks, one event observer, and the React components of the pages, with one AMD module for the suggestions of the forms.
- **Services**: `schema\manager` changes schemas and asks `schema\provisioner` for their user, role, service and token; `schema\history_manager` keeps their versions; `automation\*` has one class for each resource of Moodle; `schema\validation_store` keeps the nightly result; `schema\additional_users_eraser` takes addresses out of a definition; `event\*` are what is written to the log of the site; `health\inspector` checks them and `notification\manager` sends the report.
- **Persistence**: four tables, `local_servicemanager_schemas`, `local_servicemanager_history` `local_servicemanager_logs` and `local_servicemanager_results`, a session cache for new tokens, and the users, roles, external services and tokens of Moodle.

Three decisions shape the design: each schema has resources of its own (DEC-001), the version rises by itself (DEC-005) and a schema is enabled or disabled as its service is in Moodle (DEC-007). Their reasons are in the [decision log](../quality/decision-log.md).

## Design classes

![Packages](./class-diagram.svg)

### Schemas

![Classes of the schemas](./class-diagram-schema.svg)

### Versions

![Classes of the versions](./class-diagram-versions.svg)

### Resources of Moodle

![Classes of the resources](./class-diagram-automation.svg)

### Health

![Classes of the checks](./class-diagram-health.svg)

## Components

![Components](./components/components.svg)

## Data model

![Data model](./data-model/data-model.svg)

The links from a schema to its user, role, service and token are not foreign keys: someone can delete any of them in Moodle, and a change of the schema or the daily check finds it out.

## Deployment

![Deployment](./deployment/deployment.svg)

## Use-case realizations

| ID | Use case | Sequence |
| --- | --- | --- |
| UC-001 | [Create a schema](./use-cases/createSchema/README.md) | [sequence](./use-cases/createSchema/sequence.svg) |
| UC-002 | [Change a schema](./use-cases/editSchema/README.md) | [sequence](./use-cases/editSchema/sequence.svg) |
| UC-003 | [Restore an earlier version](./use-cases/rollbackSchema/README.md) | [sequence](./use-cases/rollbackSchema/sequence.svg) |
| UC-004 | [Check the health of the schemas](./use-cases/checkHealth/README.md) | [sequence](./use-cases/checkHealth/sequence.svg) |
| UC-005 | [Turn the web services on or off](./use-cases/changeWebServicesStatus/README.md) | [sequence](./use-cases/changeWebServicesStatus/sequence.svg) |
| UC-006 | [Open the dashboard of schemas](./use-cases/openSchemas/README.md) | [sequence](./use-cases/openSchemas/sequence.svg) |
| UC-007 | [Open a schema](./use-cases/openSchema/README.md) | [sequence](./use-cases/openSchema/sequence.svg) |
| UC-008 | [Enable or disable a schema](./use-cases/changeSchemaStatus/README.md) | [sequence](./use-cases/changeSchemaStatus/sequence.svg) |
| UC-009 | [Delete a schema](./use-cases/deleteSchema/README.md) | [sequence](./use-cases/deleteSchema/sequence.svg) |
| UC-010 | [Import schemas](./use-cases/importSchemas/README.md) | [sequence](./use-cases/importSchemas/sequence.svg) |
| UC-011 | [Export schemas](./use-cases/exportSchemas/README.md) | [sequence](./use-cases/exportSchemas/sequence.svg) |
| UC-012 | [Make or replace a token](./use-cases/replaceToken/README.md) | [sequence](./use-cases/replaceToken/sequence.svg) |
| UC-013 | [Open the version history](./use-cases/openVersions/README.md) | [sequence](./use-cases/openVersions/sequence.svg) |
| UC-014 | [Open a past version](./use-cases/openVersion/README.md) | [sequence](./use-cases/openVersion/sequence.svg) |
| UC-015 | [Compare two versions](./use-cases/compareVersions/README.md) | [sequence](./use-cases/compareVersions/sequence.svg) |
| UC-016 | [Open the health checks of a schema](./use-cases/openHealthChecks/README.md) | [sequence](./use-cases/openHealthChecks/sequence.svg) |
| UC-017 | [Follow the state of a service](./use-cases/followServiceState/README.md) | [sequence](./use-cases/followServiceState/sequence.svg) |
| UC-018 | [Delete the old health checks](./use-cases/deleteOldChecks/README.md) | [sequence](./use-cases/deleteOldChecks/sequence.svg) |
| UC-019 | [Delete the old versions](./use-cases/deleteOldVersions/README.md) | [sequence](./use-cases/deleteOldVersions/sequence.svg) |
| UC-020 | [Validate the stored schemas](./use-cases/validateSchemas/README.md) | [sequence](./use-cases/validateSchemas/sequence.svg) |
| UC-021 | [Read the reference of the YAML](./use-cases/openFormatReference/README.md) | [sequence](./use-cases/openFormatReference/sequence.svg) |

## Project configuration

See [project-configuration.md](./project-configuration.md).
