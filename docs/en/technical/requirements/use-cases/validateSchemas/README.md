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
| Goal | Find which schemas would no longer be accepted on this site, and tell whoever is responsible. |
| Type | Secondary, essential |
| Level | Subfunction |
| Requirement | RF-013 |
| Domain entities | Schema, WebServiceFunction, SiteSettings |

## Context

A scheduled task runs every day at 03:00 and passes every stored schema, disabled ones included, through the checks of a new one. It keeps the last result of each one, which the dashboard and the page of the schema show, and sends a notice when a schema fails for the first time or in a different way. It changes no status.

## Preconditions

- The cron of Moodle runs.

## Postconditions

- Success: the log of the task has a line for each schema: valid, with warnings or with errors, and its result is kept.
- Failure: a schema with errors is counted and the task goes on.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Starts the task at its time. | Reads every schema and checks its YAML (RN-001, RN-002). |
| 2 |  | Writes the result of each one and how many have errors, and keeps it (RN-023). |
| 3 |  | Sends the new or different failures to whoever receives the reports of the plugin (RN-023). |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | A schema has errors. | Lists them and counts it. | Step 2 |
| A2 | 1 | A schema has only warnings. | Lists them; it does not count as an error. | Step 2 |
| A3 | 3 | No failure is new, or nobody is to receive it. | Sends nothing. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | The ID and the name of a schema are unique, because the names of its user, its role and its service come from them. |
| RN-002 | A critical function that the site does not have, a function listed twice and a role that does not exist are errors: the schema is not saved. An optional function, a plugin, a capability or an additional user that is not found only warns. |
| RN-023 | The nightly validation keeps the last result of each schema and sends a notice when its errors are new or different, not while they stay the same. Saving or deleting the schema clears the result. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
