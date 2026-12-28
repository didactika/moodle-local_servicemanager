---
id: UC-021
name: openFormatReference
title: Read the reference of the YAML
actor: Reader
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-014
includes:
extends:
entryPoints:
interface: screens
---

# UC-021 Read the reference of the YAML

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openFormatReference/README.md) | [Design](../../../design/use-cases/openFormatReference/README.md) | [Implementation](../../../implementation/use-cases/openFormatReference/README.md) | [Tests](../../../implementation/use-cases/openFormatReference/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Reader |
| Package | Schemas |
| Goal | Know which fields a schema has, and start from an example. |
| Type | Secondary, essential |
| Level | User goal |
| Requirement | RF-014 |
| Domain entities | Schema, WebServiceFunction, RoleSettings |

## Context

The page describes the sections of a schema, its fields, the names of what it creates, and offers a full example to download.

How it is done: [YAML reference](page:reference/yaml).

## Preconditions

- The reader has `local/servicemanager:view` or `local/servicemanager:manage`.

## Postconditions

- Success: the reference is shown, or the example downloaded.
- Failure: without the capability the page is refused.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Documentation** and **YAML schema reference**. | Shows the fields of each section, and which are required. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The reader wants a file to start from. | Downloads an example schema. | End |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
