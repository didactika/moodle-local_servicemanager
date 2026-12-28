---
id: UC-016
name: openHealthChecks
title: Open the health checks of a schema
actor: Reader
package: Health
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: screens
---

# UC-016 Open the health checks of a schema

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openHealthChecks/README.md) | [Design](../../../design/use-cases/openHealthChecks/README.md) | [Implementation](../../../implementation/use-cases/openHealthChecks/README.md) | [Tests](../../../implementation/use-cases/openHealthChecks/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Reader |
| Package | Health |
| Goal | Know how a schema has been and what was found each time. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-004 |
| Domain entities | HealthLog, Schema |

## Context

The page of a schema shows its latest check. **View all health checks** opens the log, which is read a page at a time from the server.

How it is done: [Health checks](page:guides/health-checks).

## Preconditions

- The reader has `local/servicemanager:view` or `local/servicemanager:manage`.

## Postconditions

- Success: the checks are shown, the newest first, with their time, status and findings.
- Failure: the dashboard opens and says that the schema was not found.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **View all health checks**. | Shows the first twelve checks and how many there are of each status. |
| 2 | Chooses a status, a page or how many rows. | Reads those checks and shows them. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The schema was never checked. | Says so. | End |
| A2 | 2 | No check has that status. | Says so and keeps the statuses. | Step 2 |
| A3 | 2 | The address asks for a status, a page or a size that does not exist. | Shows every status, the last page or twelve rows. | Step 2 |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| Rows per page | A parameter of the address, `perpage`; it is not stored |
