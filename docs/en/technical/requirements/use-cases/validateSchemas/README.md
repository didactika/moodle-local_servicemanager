---
id: UC-020
name: validateSchemas
title: Validate the stored schemas
actor: System
package: Health
status: draft
origin: code
sourceOfTruth: code
requirement: RF-013
includes:
extends:
entryPoints:
interface: api
---

# UC-020 Validate the stored schemas

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/validateSchemas/README.md) | [Design](../../../design/use-cases/validateSchemas/README.md) | [Implementation](../../../implementation/use-cases/validateSchemas/README.md) | [Tests](../../../implementation/use-cases/validateSchemas/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System |
| Package | Health |
| Goal | Leave in the log of the task which schemas would no longer be accepted on this site. |
| Type | Secondary, essential |
| Level | Subfunction |
| Requirement | RF-013 |
| Domain entities | Schema, WebServiceFunction |

## Context

A scheduled task runs every day at 03:00 and passes every stored schema, disabled ones included, through the checks of a new one. Its result is only in the log of the task: it changes no status and tells nobody.

## Preconditions

- The cron of Moodle runs.

## Postconditions

- Success: the log of the task has a line for each schema: valid, with warnings or with errors.
- Failure: a schema with errors is counted and the task goes on.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Starts the task at its time. | Reads every schema and checks its YAML (RN-001, RN-002). |
| 2 |  | Writes the result of each one and how many have errors. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | A schema has errors. | Lists them and counts it. | Step 2 |
| A2 | 1 | A schema has only warnings. | Lists them; it does not count as an error. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | The ID and the name of a schema are unique, because the names of its user, its role and its service come from them. |
| RN-002 | A critical function that the site does not have, a function listed twice and a role that does not exist are errors: the schema is not saved. An optional function, a plugin, a capability or an additional user that is not found only warns. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
