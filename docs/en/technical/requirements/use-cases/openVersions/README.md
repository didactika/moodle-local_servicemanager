---
id: UC-013
name: openVersions
title: Open the version history
actor: Reader, Maintainer
package: Versions
status: draft
origin: code
sourceOfTruth: code
requirement: RF-006
includes:
extends:
entryPoints:
interface: screens
---

# UC-013 Open the version history

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openVersions/README.md) | [Design](../../../design/use-cases/openVersions/README.md) | [Implementation](../../../implementation/use-cases/openVersions/README.md) | [Tests](../../../implementation/use-cases/openVersions/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Maintainer |
| Package | Versions |
| Goal | Know which versions a schema has had, who made each one and why. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-006 |
| Domain entities | SchemaVersion, Schema |

## Context

**Version History** lists up to 500 versions, the newest first, with the current one marked. From here a version is opened, compared or rolled back to.

How it is done: [Versions and comparison](page:guides/versions-and-comparison).

## Preconditions

- The person has `local/servicemanager:view` or `local/servicemanager:manage`; rolling back needs `local/servicemanager:manage`.

## Postconditions

- Success: the versions that match are shown, with their author, date and reason.
- Failure: the dashboard opens and says that the schema was not found.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Version History**. | Lists the versions and marks the current one. |
| 2 | Types in the search or chooses a period. | Leaves the versions that match by number, author, reason or date. |
| 3 | Opens the YAML of a version. | Loads it and shows it under its row. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The user who made a version no longer exists. | Lists it as made by an unknown user. | Step 2 |
| A2 | 2 | No version matches. | Says so and offers to clear the search and the filters. | Step 1 |
| A3 | 3 | The YAML cannot be loaded. | Says so and lets the maintainer try again. | Step 3 |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| Version | `SchemaVersion.version` |
| Date | `SchemaVersion.timecreated` |
