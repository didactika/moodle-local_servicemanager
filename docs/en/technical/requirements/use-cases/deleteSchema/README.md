---
id: UC-009
name: deleteSchema
title: Delete a schema
actor: Maintainer, Integration
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-009 Delete a schema

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteSchema/README.md) | [Design](../../../design/use-cases/deleteSchema/README.md) | [Implementation](../../../implementation/use-cases/deleteSchema/README.md) | [Tests](../../../implementation/use-cases/deleteSchema/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Maintainer, Integration |
| Package | Schemas |
| Goal | Remove a web service with everything it created. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-005, RF-007 |
| Domain entities | Schema, SchemaVersion, HealthLog, ServiceUser, ServiceRole, ExternalService, Token |

## Context

**Delete** is on the page of a schema, in the menu of its row and in the bar of the chosen schemas. An integration calls `local_servicemanager_delete_schema`. Uninstalling the plugin deletes every schema the same way.

How it is done: [Disable or delete a schema](page:guides/administrators/disable-or-delete-a-schema).

## Preconditions

- The person or the account of the integration has `local/servicemanager:manage`.

## Postconditions

- Success: the schema, its versions, its checks, its validation result, its token, its service, its role and its user no longer exist.
- Failure: nothing is deleted and the reason is shown.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Delete** on a schema. | Asks for confirmation. |
| 2 | Confirms. Writes it to the log of the site (RN-021). | Deletes the token, the service, the role and the user, and then the validation result, the checks, the versions and the schema. |
| 3 |  | Opens the dashboard and says so. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The maintainer cancels. | Deletes nothing. | End |
| A2 | 1 | The maintainer chooses several schemas in the dashboard. | Asks once and deletes them one by one; one that fails does not stop the others. | Step 3 |
| A3 | 1 | The schema does not exist. | Says that it was not found. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-021 | What is done to a schema and to its token is written to the log of the site, once for each real change, with who did it, the ID of the schema and its version; never a token or an address. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
