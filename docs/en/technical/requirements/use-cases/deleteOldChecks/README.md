---
id: UC-018
name: deleteOldChecks
title: Delete the old health checks
actor: System
package: Health
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: api
---

# UC-018 Delete the old health checks

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteOldChecks/README.md) | [Design](../../../design/use-cases/deleteOldChecks/README.md) | [Implementation](../../../implementation/use-cases/deleteOldChecks/README.md) | [Tests](../../../implementation/use-cases/deleteOldChecks/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System |
| Package | Health |
| Goal | Keep the log of the checks for the time the site chose. |
| Type | Secondary, essential |
| Level | Subfunction |
| Requirement | RF-012 |
| Domain entities | HealthLog, SiteSettings |

## Context

A scheduled task runs every minute and deletes the checks older than 30 days, unless the settings say otherwise.

How it is done: [Settings](page:reference/settings).

## Preconditions

- The cron of Moodle runs.

## Postconditions

- Success: no check is older than the setting allows (RN-017).
- Failure: nothing is deleted and the log of the task says why.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Starts the task at its time. | Reads the setting and deletes the checks that are older. |
| 2 |  | Writes how many in the log of the task. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The cleanup is off. | Deletes nothing and says so in the log of the task. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-017 | The checks are kept for 30 days and each schema keeps its 10 newest versions, unless the settings say otherwise or turn the cleanup off. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
