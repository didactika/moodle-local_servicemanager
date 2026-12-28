---
id: UC-014
name: openVersion
title: Open a past version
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

# UC-014 Open a past version

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openVersion/README.md) | [Design](../../../design/use-cases/openVersion/README.md) | [Implementation](../../../implementation/use-cases/openVersion/README.md) | [Tests](../../../implementation/use-cases/openVersion/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Maintainer |
| Package | Versions |
| Goal | See a schema as it was in one version. |
| Type | Secondary, essential |
| Level | User goal |
| Requirement | RF-006 |
| Domain entities | SchemaVersion, WebServiceFunction, Capability, RoleSettings |

## Context

The page is that of a schema without actions, resources, token or checks: only what the YAML of that version said.

How it is done: [Versions and comparison](page:guides/versions-and-comparison).

## Preconditions

- The page needs `local/servicemanager:view` or `local/servicemanager:manage`, as the history that leads to it does.

## Postconditions

- Success: the version is shown and nothing can be changed.
- Failure: an error says that the version was not found.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **View** on a version of the history. | Reads the YAML of that version and shows its data, functions, access and role. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The version was deleted by the retention, or never existed. | Says that it was not found. | End |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
