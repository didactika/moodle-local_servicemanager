---
id: UC-021
name: openFormatReference
title: Read the reference of the YAML
status: draft
origin: code
sourceOfTruth: code
---

# UC-021 Read the reference of the YAML — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openFormatReference/README.md) | **Analysis** | [Design](../../../design/use-cases/openFormatReference/README.md) | [Implementation](../../../implementation/use-cases/openFormatReference/README.md) | [Tests](../../../implementation/use-cases/openFormatReference/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openFormatReference/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenFormatReferenceView | boundary | The page of the reference. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SchemaController` answers with the example file. |

## Collaboration

![Collaboration](./collaboration.svg)
