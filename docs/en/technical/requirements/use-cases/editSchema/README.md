---
id: UC-002
name: editSchema
title: Change a schema
actor: Maintainer, Integration
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 Change a schema

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/editSchema/README.md) | [Design](../../../design/use-cases/editSchema/README.md) | [Implementation](../../../implementation/use-cases/editSchema/README.md) | [Tests](../../../implementation/use-cases/editSchema/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Maintainer, Integration |
| Package | Schemas |
| Goal | Change what a service may do and bring what the schema created in line with it. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-002, RF-007 |
| Domain entities | Schema, SchemaVersion, WebServiceFunction, Capability, RoleSettings, AdditionalUser, ServiceUser, ServiceRole, ExternalService, Token |

## Context

**Edit** opens the form of a new schema, filled in. The ID is shown but cannot be changed. An integration sends the whole YAML to `local_servicemanager_update_schema`.

How it is done: [Edit a schema](page:guides/administrators/edit-a-schema).

## Preconditions

- The person or the account of the integration has `local/servicemanager:manage`.
- The schema exists.

## Postconditions

- Success: the schema, its user, its role, its service and its functions match what was written, and a change of the definition is a new version.
- Failure: the schema is not saved and the reason is shown.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Edit** on a schema. | Opens the form with what the schema says. |
| 2 | Changes the fields or the YAML and selects **Save changes**. | Checks the schema (RN-001, RN-002, RN-005). |
| 3 |  | Works out the version (RN-004). |
| 4 |  | Brings the user, the role (RN-018), the service and its functions in line; whoever was removed from the additional users loses the authorisation (RN-012). Then keeps the version in the history. |
| 5 |  | Opens the page of the schema. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The schema has an error, or its ID is another one. | Says which one and keeps what was written. | Step 2 |
| A2 | 2 | What was written says the same as the schema. | Keeps it as it was, comments included, and says so. | End |
| A3 | 3 | The version was used before, is empty or is lower than the latest one. | Saves the next one and says which. | Step 4 |
| A4 | 3 | Only the name, the maintainer or the description changed. | Keeps the version and adds no row to the history. | Step 4 |
| A5 | 4 | Someone deleted the user, the role or the service in Moodle. | Creates it again; a service made again gets the token that was left. | Step 5 |
| A6 | 2 | The maintainer cancels. | Goes back to the page of the schema. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | The ID and the name of a schema are unique, because the names of its user, its role and its service come from them. |
| RN-002 | A critical function that the site does not have, a function listed twice and a role that does not exist are errors: the schema is not saved. An optional function, a plugin, a capability or an additional user that is not found only warns. |
| RN-004 | A change of the definition is a new version: the one written when it was never used and is not lower than the latest; otherwise the latest with its last number raised by one. A change of only the name, the maintainer or the description keeps the version. A schema without a version starts at 1.0.0. |
| RN-005 | The ID of a schema never changes. |
| RN-012 | The additional users are authorised on the service. Whoever is removed from the list loses it, also with an import or a rollback; whoever was authorised by hand in Moodle keeps it, and so does the service user. |
| RN-018 | The role has the capabilities that its functions declare, the extra ones, and `webservice/rest:use` and `webservice/soap:use`. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| Schema ID | `Schema.schema_id` |
| Required functions | `WebServiceFunction.critical` |
| Additional users | `AdditionalUser.email` |
