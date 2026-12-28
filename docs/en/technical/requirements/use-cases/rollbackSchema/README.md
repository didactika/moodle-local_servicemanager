---
id: UC-003
name: rollbackSchema
title: Restore an earlier version
actor: Maintainer
package: Versions
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: screens
---

# UC-003 Restore an earlier version

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/rollbackSchema/README.md) | [Design](../../../design/use-cases/rollbackSchema/README.md) | [Implementation](../../../implementation/use-cases/rollbackSchema/README.md) | [Tests](../../../implementation/use-cases/rollbackSchema/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Maintainer |
| Package | Versions |
| Goal | Return a schema, and what it created, to an earlier version. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-003 |
| Domain entities | Schema, SchemaVersion, ServiceUser, ServiceRole, ExternalService, AdditionalUser |

## Context

**Rollback** is on every version of the history except the current one.

How it is done: [Versions and comparison](page:guides/versions-and-comparison).

## Preconditions

- The maintainer has `local/servicemanager:manage`.
- The history has a version that is not the current one.

## Postconditions

- Success: the schema, its role, its service, its functions and its additional users are those of the chosen version.
- Failure: the schema stays as it was and a message says so; no backup is kept.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Rollback** on a version. | Asks for confirmation. |
| 2 | Confirms. | Notes the state it leaves, to keep it if the rollback succeeds and it is not the newest one of the history (RN-006). |
| 3 |  | Checks the YAML of that version against the site (RN-002), gives it back to the schema with its number (RN-007) and brings the resources in line, the additional users included (RN-012). |
| 4 |  | Shows the history with the new current version, without a row for the rollback itself. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The maintainer cancels. | Changes nothing. | End |
| A2 | 2 | The version is not of this schema, or no longer exists. | Refuses it. | Step 1 |
| A3 | 3 | The version is no longer valid on this site: a critical function or a role is gone. | Refuses it; no backup is kept. | Step 1 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-002 | A critical function that the site does not have, a function listed twice and a role that does not exist are errors: the schema is not saved. An optional function, a plugin, a capability or an additional user that is not found only warns. |
| RN-006 | A rollback that succeeds keeps the state it leaves, unless that state is the newest version of the history. |
| RN-007 | Only a rollback takes a schema to a lower version. |
| RN-012 | The additional users are authorised on the service. Whoever is removed from the list loses it, also with an import or a rollback; whoever was authorised by hand in Moodle keeps it, and so does the service user. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
