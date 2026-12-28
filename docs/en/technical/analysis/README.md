---
id: ANA
status: draft
origin: code
sourceOfTruth: code
---

# Analysis

## Analysis classes

Each use case has a view; those that a script can also start have an API, and those of the system start from its scheduler or its events. Each main concept has a control that is the only one to change it. A view talks to controls, never to the concepts.

![Analysis classes](./class-diagram.svg)

### Schemas

![Analysis classes that list the schemas](./class-diagram-schemas.svg)

![Analysis classes of the page of a schema](./class-diagram-schemas-detail.svg)

![Analysis classes that change the schemas](./class-diagram-schemas-changes.svg)

### Versions

![Analysis classes of Versions](./class-diagram-versions.svg)

### Health

![Analysis classes of the state of the services](./class-diagram-health.svg)

![Analysis classes that the scheduler starts](./class-diagram-health-scheduler.svg)

### Exchange

![Analysis classes of Exchange](./class-diagram-exchange.svg)

## Use-case realizations

| ID | Use case | Collaboration |
| --- | --- | --- |
| UC-001 | [Create a schema](./use-cases/createSchema/README.md) | [collaboration](./use-cases/createSchema/collaboration.svg) |
| UC-002 | [Change a schema](./use-cases/editSchema/README.md) | [collaboration](./use-cases/editSchema/collaboration.svg) |
| UC-003 | [Restore an earlier version](./use-cases/rollbackSchema/README.md) | [collaboration](./use-cases/rollbackSchema/collaboration.svg) |
| UC-004 | [Check the health of the schemas](./use-cases/checkHealth/README.md) | [collaboration](./use-cases/checkHealth/collaboration.svg) |
| UC-005 | [Turn the web services on or off](./use-cases/changeWebServicesStatus/README.md) | [collaboration](./use-cases/changeWebServicesStatus/collaboration.svg) |
| UC-006 | [Open the dashboard of schemas](./use-cases/openSchemas/README.md) | [collaboration](./use-cases/openSchemas/collaboration.svg) |
| UC-007 | [Open a schema](./use-cases/openSchema/README.md) | [collaboration](./use-cases/openSchema/collaboration.svg) |
| UC-008 | [Enable or disable a schema](./use-cases/changeSchemaStatus/README.md) | [collaboration](./use-cases/changeSchemaStatus/collaboration.svg) |
| UC-009 | [Delete a schema](./use-cases/deleteSchema/README.md) | [collaboration](./use-cases/deleteSchema/collaboration.svg) |
| UC-010 | [Import schemas](./use-cases/importSchemas/README.md) | [collaboration](./use-cases/importSchemas/collaboration.svg) |
| UC-011 | [Export schemas](./use-cases/exportSchemas/README.md) | [collaboration](./use-cases/exportSchemas/collaboration.svg) |
| UC-012 | [Make or replace a token](./use-cases/replaceToken/README.md) | [collaboration](./use-cases/replaceToken/collaboration.svg) |
| UC-013 | [Open the version history](./use-cases/openVersions/README.md) | [collaboration](./use-cases/openVersions/collaboration.svg) |
| UC-014 | [Open a past version](./use-cases/openVersion/README.md) | [collaboration](./use-cases/openVersion/collaboration.svg) |
| UC-015 | [Compare two versions](./use-cases/compareVersions/README.md) | [collaboration](./use-cases/compareVersions/collaboration.svg) |
| UC-016 | [Open the health checks of a schema](./use-cases/openHealthChecks/README.md) | [collaboration](./use-cases/openHealthChecks/collaboration.svg) |
| UC-017 | [Follow the state of a service](./use-cases/followServiceState/README.md) | [collaboration](./use-cases/followServiceState/collaboration.svg) |
| UC-018 | [Delete the old health checks](./use-cases/deleteOldChecks/README.md) | [collaboration](./use-cases/deleteOldChecks/collaboration.svg) |
| UC-019 | [Delete the old versions](./use-cases/deleteOldVersions/README.md) | [collaboration](./use-cases/deleteOldVersions/collaboration.svg) |
| UC-020 | [Validate the stored schemas](./use-cases/validateSchemas/README.md) | [collaboration](./use-cases/validateSchemas/collaboration.svg) |
| UC-021 | [Read the reference of the YAML](./use-cases/openFormatReference/README.md) | [collaboration](./use-cases/openFormatReference/collaboration.svg) |
