---
id: UC-011
name: exportSchemas
title: Export schemas
actor: Reader, Maintainer
package: Exchange
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: screens
---

# UC-011 Export schemas

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/exportSchemas/README.md) | [Design](../../../design/use-cases/exportSchemas/README.md) | [Implementation](../../../implementation/use-cases/exportSchemas/README.md) | [Tests](../../../implementation/use-cases/exportSchemas/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Reader, Maintainer |
| Package | Exchange |
| Goal | Take one or more schemas out of the site as files. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-005 |
| Domain entities | Schema, ExchangeFile, AdditionalUser |

## Context

**Export** gives one schema as YAML, **Export All** every one in a ZIP, and the bar of the chosen schemas those in a ZIP. The files have the stored YAML: no tokens, but the addresses of the additional users.

How it is done: [Import and export](page:guides/administrators/import-and-export).

## Preconditions

- The reader has `local/servicemanager:view` or `local/servicemanager:manage`; the bar of the chosen schemas needs `local/servicemanager:manage`.

## Postconditions

- Success: the browser downloads the file.
- Failure: nothing is downloaded and the reason is shown.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Export** on a schema. | Sends its YAML, named after its ID. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The reader selects **Export All**. | Sends a ZIP with a YAML file for each schema and `manifest.json`. | End |
| A2 | 1 | The maintainer chooses schemas in the dashboard and selects **Export**. | Sends a ZIP with those. | End |
| A3 | 1 | The schema does not exist, or there are none. | Says so. | End |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
