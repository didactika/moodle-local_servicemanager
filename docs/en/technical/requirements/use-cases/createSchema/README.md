---
id: UC-001
name: createSchema
title: Create a schema
actor: Maintainer, Integration
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-001 Create a schema

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/createSchema/README.md) | [Design](../../../design/use-cases/createSchema/README.md) | [Implementation](../../../implementation/use-cases/createSchema/README.md) | [Tests](../../../implementation/use-cases/createSchema/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Maintainer, Integration |
| Package | Schemas |
| Goal | Get a web service ready for one consumer from a description of what it needs. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-001, RF-007 |
| Domain entities | Schema, SchemaVersion, WebServiceFunction, Capability, RoleSettings, AdditionalUser, ServiceUser, ServiceRole, ExternalService, Token |

## Context

**New schema** opens a form with two tabs, **Guided form** and **YAML editor**. Both end in the same YAML and pass the same checks. An integration sends the YAML to `local_servicemanager_create_schema`.

How it is done: [Create a schema](page:guides/administrators/create-a-schema).

## Preconditions

- The person or the account of the integration has `local/servicemanager:manage`.

## Postconditions

- Success: the schema exists, enabled, with its service user, its role, its external service and, when it was asked for, its token; its first version is in the history.
- Failure: nothing is created and the reason is shown.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **New schema**. | Opens the guided form. |
| 2 | Writes the ID and the name, and chooses the functions, the access and the role. | Suggests functions, capabilities, plugins and users while the person types. |
| 3 | Selects **Create schema**. | Checks the schema (RN-001, RN-002, RN-019). |
| 4 |  | Creates the service user, the role with its capabilities (RN-018), the external service with its functions and the token, and authorises the additional users (RN-012). |
| 5 |  | Opens the page of the schema and shows the token once (RN-013). |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The maintainer chooses the YAML editor or **Review as YAML**. | Shows the YAML, with what was filled in when it comes from the guided form. | Step 3 |
| A2 | 3 | The schema has an error: the ID or the name is taken, a critical function is missing, a role does not exist or the YAML is not valid. | Says which one and keeps what was written. | Step 2 |
| A3 | 4 | Something fails while the resources are created. | Removes what was already created (RN-003) and says why. | Step 2 |
| A4 | 4 | An optional function, a plugin, a capability or an additional user is not found. | Creates the schema with the status **Warning** and lists what is missing. | Step 5 |
| A5 | 2 | The maintainer cancels. | Goes back to the dashboard. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | The ID and the name of a schema are unique, because the names of its user, its role and its service come from them. |
| RN-002 | A critical function that the site does not have, a function listed twice and a role that does not exist are errors: the schema is not saved. An optional function, a plugin, a capability or an additional user that is not found only warns. |
| RN-003 | Everything a new schema creates is removed when any part fails. |
| RN-012 | The additional users are authorised on the service. Whoever is removed from the list loses it, also with an import or a rollback; whoever was authorised by hand in Moodle keeps it, and so does the service user. |
| RN-013 | A token is shown once, to whoever made it. A new token invalidates the previous one at once. An import never makes one. |
| RN-018 | The role has the capabilities that its functions declare, the extra ones, and `webservice/rest:use` and `webservice/soap:use`. |
| RN-019 | An ID has only letters, digits and dots, and at most 50 characters. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| Schema ID | `Schema.schema_id` |
| Required functions | `WebServiceFunction.critical` |
| Optional functions | `WebServiceFunction.critical` |
| Additional users | `AdditionalUser.email` |
| Generate the token automatically | A parameter of the creation; it is not stored. |
