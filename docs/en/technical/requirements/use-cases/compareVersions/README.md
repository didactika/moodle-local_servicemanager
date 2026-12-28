---
id: UC-015
name: compareVersions
title: Compare two versions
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

# UC-015 Compare two versions

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/compareVersions/README.md) | [Design](../../../design/use-cases/compareVersions/README.md) | [Implementation](../../../implementation/use-cases/compareVersions/README.md) | [Tests](../../../implementation/use-cases/compareVersions/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Maintainer |
| Package | Versions |
| Goal | Know what changed between two versions of a schema. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-006 |
| Domain entities | SchemaVersion |

## Context

**What changed** says the differences in terms of the schema; under it are the lines of both versions, side by side or together.

How it is done: [Versions and comparison](page:guides/versions-and-comparison).

## Preconditions

- The page needs `local/servicemanager:view` or `local/servicemanager:manage`, as the history that leads to it does.
- The history has two versions.

## Postconditions

- Success: the changes of the functions, the capabilities, the users, the plugins and the role are listed, and each line that changed is marked.
- Failure: an error says that one of the versions was not found.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Chooses two versions in the history. | Shows the bar with **Compare Versions**. |
| 2 | Selects **Compare Versions**. | Shows what changed, from the older to the newer, and the lines. |
| 3 | Changes the view, or goes from one change to the next. | Folds or opens the lines that did not change and moves to the chosen change. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | Only one version is chosen, or a third one. | Keeps the button off, or refuses the third one. | Step 1 |
| A2 | 2 | The two versions are identical. | Says so. | End |
| A3 | 2 | One of the versions was not found. | Shows an error. | End |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| Only the changes | A choice of the page; it is not stored. |
