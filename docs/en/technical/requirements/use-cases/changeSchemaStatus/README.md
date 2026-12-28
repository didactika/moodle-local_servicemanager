---
id: UC-008
name: changeSchemaStatus
title: Enable or disable a schema
actor: Maintainer
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: screens
---

# UC-008 Enable or disable a schema

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/changeSchemaStatus/README.md) | [Design](../../../design/use-cases/changeSchemaStatus/README.md) | [Implementation](../../../implementation/use-cases/changeSchemaStatus/README.md) | [Tests](../../../implementation/use-cases/changeSchemaStatus/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Maintainer |
| Package | Schemas |
| Goal | Stop a web service for a while, or make it answer again, without losing it. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-005 |
| Domain entities | Schema, ServiceUser, ExternalService |

## Context

**Disable** and **Enable** are on the page of a schema, in the menu of its row and in the bar of the chosen schemas.

How it is done: [Disable or delete a schema](page:guides/administrators/disable-or-delete-a-schema).

## Preconditions

- The maintainer has `local/servicemanager:manage`.

## Postconditions

- Success: the external service is disabled and the service user suspended, or both are back; nothing is deleted.
- Failure: nothing changes and a message says so.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Disable** or **Enable** on the page of a schema. | Changes the external service and its user (RN-009). |
| 2 |  | Shows the new state on the same page, with a message. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The maintainer chooses the schemas in the dashboard. | Changes all of them, loads the dashboard again and says how many. | End |
| A2 | 1 | The change is refused: the schema does not exist or the capability is missing. | Says that it could not be saved. | Step 1 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-009 | Disabling a schema disables its service and suspends its user; nothing is deleted, and the schema is not checked while it is disabled. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
