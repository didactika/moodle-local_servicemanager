---
id: UC-019
name: deleteOldVersions
title: Delete the old versions
actor: System
package: Versions
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: api
---

# UC-019 Delete the old versions

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/deleteOldVersions/README.md) | [Design](../../../design/use-cases/deleteOldVersions/README.md) | [Implementation](../../../implementation/use-cases/deleteOldVersions/README.md) | [Tests](../../../implementation/use-cases/deleteOldVersions/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System |
| Package | Versions |
| Goal | Keep the history of each schema at the size the site chose. |
| Type | Secondary, essential |
| Level | Subfunction |
| Requirement | RF-012 |
| Domain entities | SchemaVersion, SiteSettings |

## Context

A scheduled task runs every day at 02:00 and keeps the ten newest versions of each schema, unless the settings say otherwise.

How it is done: [Settings](page:reference/settings).

## Preconditions

- The cron of Moodle runs.

## Postconditions

- Success: no schema has more versions than the setting allows (RN-017).
- Failure: nothing is deleted and the log of the task says why.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Starts the task at its time. | Reads the setting and counts the versions of each schema, the newest first. |
| 2 |  | Deletes those over the limit and writes it in the log of the task. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The retention is off, or its number is zero or less. | Deletes nothing and says so in the log of the task. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-017 | The checks are kept for 30 days and each schema keeps its 10 newest versions, unless the settings say otherwise or turn the cleanup off. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
