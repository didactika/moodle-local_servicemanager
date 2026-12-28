---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actors

| Actor | Type | Goal | Related use cases |
| --- | --- | --- | --- |
| Maintainer | Primary | Describes the service of each consumer and keeps it up to date. Has `local/servicemanager:manage`, which only site administrators have until it is given to a role, which also opens the pages of [UC-006](./use-cases/openSchemas/README.md) and [UC-007](./use-cases/openSchema/README.md). | [UC-001](./use-cases/createSchema/README.md), [UC-002](./use-cases/editSchema/README.md), [UC-003](./use-cases/rollbackSchema/README.md), [UC-008](./use-cases/changeSchemaStatus/README.md), [UC-009](./use-cases/deleteSchema/README.md), [UC-010](./use-cases/importSchemas/README.md), [UC-011](./use-cases/exportSchemas/README.md), [UC-012](./use-cases/replaceToken/README.md), [UC-013](./use-cases/openVersions/README.md), [UC-014](./use-cases/openVersion/README.md), [UC-015](./use-cases/compareVersions/README.md) |
| Reader | Primary | Looks at the schemas, their status, their checks and their versions, and exports them. Has `local/servicemanager:view`, which managers have by default. | [UC-006](./use-cases/openSchemas/README.md), [UC-007](./use-cases/openSchema/README.md), [UC-011](./use-cases/exportSchemas/README.md), [UC-013](./use-cases/openVersions/README.md), [UC-014](./use-cases/openVersion/README.md), [UC-015](./use-cases/compareVersions/README.md), [UC-016](./use-cases/openHealthChecks/README.md), [UC-021](./use-cases/openFormatReference/README.md) |
| Administrator | Primary | Decides whether the web services of the site answer. Has `moodle/site:config`. | [UC-005](./use-cases/changeWebServicesStatus/README.md) |
| Integration | System | A script that keeps the schemas with the web services of the plugin and a token of its own; its account needs the capability of each function. | [UC-001](./use-cases/createSchema/README.md), [UC-002](./use-cases/editSchema/README.md), [UC-006](./use-cases/openSchemas/README.md), [UC-007](./use-cases/openSchema/README.md), [UC-009](./use-cases/deleteSchema/README.md) |
| System | System | Moodle itself: its scheduler, at the times of `db/tasks.php`, and the event that announces a change of an external service. | [UC-004](./use-cases/checkHealth/README.md), [UC-017](./use-cases/followServiceState/README.md), [UC-018](./use-cases/deleteOldChecks/README.md), [UC-019](./use-cases/deleteOldVersions/README.md), [UC-020](./use-cases/validateSchemas/README.md) |

What each capability allows is in [Permissions](page:reference/permissions).
