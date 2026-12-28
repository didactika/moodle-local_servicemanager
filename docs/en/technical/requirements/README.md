---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements

## Index

- [Vision](./vision.md)
- [Actors](./actors.md)
- [Requirements catalogue](./requirements.md)

## Use cases

<!-- use-cases:start -->

21 use cases, 5 actors.

| ID | Use case | Actor | Package | Requirement | Analysis | Design | Implementation | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [Create a schema](./use-cases/createSchema/README.md) | [Maintainer](./context-maintainer.svg), [Integration](./context-integration.svg) | Schemas | RF-001, RF-007 | [card](../analysis/use-cases/createSchema/README.md) | [card](../design/use-cases/createSchema/README.md) | [card](../implementation/use-cases/createSchema/README.md) | draft |
| UC-002 | [Change a schema](./use-cases/editSchema/README.md) | [Maintainer](./context-maintainer.svg), [Integration](./context-integration.svg) | Schemas | RF-002, RF-007 | [card](../analysis/use-cases/editSchema/README.md) | [card](../design/use-cases/editSchema/README.md) | [card](../implementation/use-cases/editSchema/README.md) | draft |
| UC-003 | [Restore an earlier version](./use-cases/rollbackSchema/README.md) | [Maintainer](./context-maintainer.svg) | Versions | RF-003 | [card](../analysis/use-cases/rollbackSchema/README.md) | [card](../design/use-cases/rollbackSchema/README.md) | [card](../implementation/use-cases/rollbackSchema/README.md) | draft |
| UC-004 | [Check the health of the schemas](./use-cases/checkHealth/README.md) | [System](./context-system.svg) | Health | RF-004 | [card](../analysis/use-cases/checkHealth/README.md) | [card](../design/use-cases/checkHealth/README.md) | [card](../implementation/use-cases/checkHealth/README.md) | draft |
| UC-005 | [Turn the web services on or off](./use-cases/changeWebServicesStatus/README.md) | [Administrator](./context-administrator.svg) | Health | RF-008 | [card](../analysis/use-cases/changeWebServicesStatus/README.md) | [card](../design/use-cases/changeWebServicesStatus/README.md) | [card](../implementation/use-cases/changeWebServicesStatus/README.md) | draft |
| UC-006 | [Open the dashboard of schemas](./use-cases/openSchemas/README.md) | [Reader](./context-reader.svg), [Integration](./context-integration.svg) | Schemas | RF-009, RF-007 | [card](../analysis/use-cases/openSchemas/README.md) | [card](../design/use-cases/openSchemas/README.md) | [card](../implementation/use-cases/openSchemas/README.md) | draft |
| UC-007 | [Open a schema](./use-cases/openSchema/README.md) | [Reader](./context-reader.svg), [Integration](./context-integration.svg) | Schemas | RF-009, RF-007 | [card](../analysis/use-cases/openSchema/README.md) | [card](../design/use-cases/openSchema/README.md) | [card](../implementation/use-cases/openSchema/README.md) | draft |
| UC-008 | [Enable or disable a schema](./use-cases/changeSchemaStatus/README.md) | [Maintainer](./context-maintainer.svg) | Schemas | RF-005 | [card](../analysis/use-cases/changeSchemaStatus/README.md) | [card](../design/use-cases/changeSchemaStatus/README.md) | [card](../implementation/use-cases/changeSchemaStatus/README.md) | draft |
| UC-009 | [Delete a schema](./use-cases/deleteSchema/README.md) | [Maintainer](./context-maintainer.svg), [Integration](./context-integration.svg) | Schemas | RF-005, RF-007 | [card](../analysis/use-cases/deleteSchema/README.md) | [card](../design/use-cases/deleteSchema/README.md) | [card](../implementation/use-cases/deleteSchema/README.md) | draft |
| UC-010 | [Import schemas](./use-cases/importSchemas/README.md) | [Maintainer](./context-maintainer.svg) | Exchange | RF-005 | [card](../analysis/use-cases/importSchemas/README.md) | [card](../design/use-cases/importSchemas/README.md) | [card](../implementation/use-cases/importSchemas/README.md) | draft |
| UC-011 | [Export schemas](./use-cases/exportSchemas/README.md) | [Reader](./context-reader.svg), [Maintainer](./context-maintainer.svg) | Exchange | RF-005 | [card](../analysis/use-cases/exportSchemas/README.md) | [card](../design/use-cases/exportSchemas/README.md) | [card](../implementation/use-cases/exportSchemas/README.md) | draft |
| UC-012 | [Make or replace a token](./use-cases/replaceToken/README.md) | [Maintainer](./context-maintainer.svg) | Schemas | RF-010 | [card](../analysis/use-cases/replaceToken/README.md) | [card](../design/use-cases/replaceToken/README.md) | [card](../implementation/use-cases/replaceToken/README.md) | draft |
| UC-013 | [Open the version history](./use-cases/openVersions/README.md) | [Reader](./context-reader.svg), [Maintainer](./context-maintainer.svg) | Versions | RF-006 | [card](../analysis/use-cases/openVersions/README.md) | [card](../design/use-cases/openVersions/README.md) | [card](../implementation/use-cases/openVersions/README.md) | draft |
| UC-014 | [Open a past version](./use-cases/openVersion/README.md) | [Reader](./context-reader.svg), [Maintainer](./context-maintainer.svg) | Versions | RF-006 | [card](../analysis/use-cases/openVersion/README.md) | [card](../design/use-cases/openVersion/README.md) | [card](../implementation/use-cases/openVersion/README.md) | draft |
| UC-015 | [Compare two versions](./use-cases/compareVersions/README.md) | [Reader](./context-reader.svg), [Maintainer](./context-maintainer.svg) | Versions | RF-006 | [card](../analysis/use-cases/compareVersions/README.md) | [card](../design/use-cases/compareVersions/README.md) | [card](../implementation/use-cases/compareVersions/README.md) | draft |
| UC-016 | [Open the health checks of a schema](./use-cases/openHealthChecks/README.md) | [Reader](./context-reader.svg) | Health | RF-004 | [card](../analysis/use-cases/openHealthChecks/README.md) | [card](../design/use-cases/openHealthChecks/README.md) | [card](../implementation/use-cases/openHealthChecks/README.md) | draft |
| UC-017 | [Follow the state of a service](./use-cases/followServiceState/README.md) | [System](./context-system.svg) | Health | RF-011 | [card](../analysis/use-cases/followServiceState/README.md) | [card](../design/use-cases/followServiceState/README.md) | [card](../implementation/use-cases/followServiceState/README.md) | draft |
| UC-018 | [Delete the old health checks](./use-cases/deleteOldChecks/README.md) | [System](./context-system.svg) | Health | RF-012 | [card](../analysis/use-cases/deleteOldChecks/README.md) | [card](../design/use-cases/deleteOldChecks/README.md) | [card](../implementation/use-cases/deleteOldChecks/README.md) | draft |
| UC-019 | [Delete the old versions](./use-cases/deleteOldVersions/README.md) | [System](./context-system.svg) | Versions | RF-012 | [card](../analysis/use-cases/deleteOldVersions/README.md) | [card](../design/use-cases/deleteOldVersions/README.md) | [card](../implementation/use-cases/deleteOldVersions/README.md) | draft |
| UC-020 | [Validate the stored schemas](./use-cases/validateSchemas/README.md) | [System](./context-system.svg) | Health | RF-013 | [card](../analysis/use-cases/validateSchemas/README.md) | [card](../design/use-cases/validateSchemas/README.md) | [card](../implementation/use-cases/validateSchemas/README.md) | draft |
| UC-021 | [Read the reference of the YAML](./use-cases/openFormatReference/README.md) | [Reader](./context-reader.svg) | Schemas | RF-014 | [card](../analysis/use-cases/openFormatReference/README.md) | [card](../design/use-cases/openFormatReference/README.md) | [card](../implementation/use-cases/openFormatReference/README.md) | draft |

### Use-case diagram

![Use cases](./use-case-overview.svg)

### By actor

#### Administrator

![Administrator](./use-cases-administrator.svg)

#### Integration

![Integration](./use-cases-integration.svg)

#### Maintainer

![Maintainer](./use-cases-maintainer.svg)

#### Reader

![Reader](./use-cases-reader.svg)

#### System

![System](./use-cases-system.svg)

### By package

#### Schemas

![Schemas](./use-cases-package_schemas.svg)

#### Versions

![Versions](./use-cases-package_versions.svg)

#### Health

![Health](./use-cases-package_health.svg)

#### Exchange

![Exchange](./use-cases-package_exchange.svg)

<!-- use-cases:end -->

## Conventions

- The context diagram of an actor shows the situations the actor can be in; each arrow is a use case.
- The specification of a use case is a conversation between the actor and the system: a bold line is the main flow, a dashed one an alternative and a dotted one giving up. The codes `A1`, `A2`... are those of its alternative flows.
