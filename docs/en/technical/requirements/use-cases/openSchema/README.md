---
id: UC-007
name: openSchema
title: Open a schema
actor: Reader, Integration
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-007 Open a schema

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openSchema/README.md) | [Design](../../../design/use-cases/openSchema/README.md) | [Implementation](../../../implementation/use-cases/openSchema/README.md) | [Tests](../../../implementation/use-cases/openSchema/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Reader, Integration |
| Package | Schemas |
| Goal | See on one page what a schema is, what it created and how it is. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-009, RF-007 |
| Domain entities | Schema, WebServiceFunction, Capability, RoleSettings, ServiceUser, ServiceRole, ExternalService, Token, HealthLog |

## Context

The page shows the information of the schema, its functions with the capabilities each one needs, what it created with a link to Moodle, its access, its role its latest check and, when the nightly validation found something, its messages; next to the token, the day it expires. An integration reads one schema, YAML included, with `local_servicemanager_get_schema`.

How it is done: [The page of a schema](page:guides/schema-page).

## Preconditions

- The person has `local/servicemanager:view` or `local/servicemanager:manage`; the account of the integration has `local/servicemanager:view`.

## Postconditions

- Success: the schema is shown; the actions that change it appear only with `local/servicemanager:manage`.
- Failure: the dashboard opens and says that the schema was not found.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects the name of a schema, or **View**. | Reads the schema, the state of its service (RN-014) and what it created, and shows the page. |
| 2 | Opens the capabilities of a function. | Lists them in a window. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The schema does not exist. | Goes back to the dashboard and says so. | End |
| A2 | 1 | This Moodle lacks one of its functions. | Marks it and counts how many are missing. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-014 | A schema is enabled or disabled as its service is in Moodle. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
