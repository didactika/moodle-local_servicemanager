---
id: UC-014
name: openVersion
title: Open a past version
status: draft
origin: code
sourceOfTruth: code
---

# UC-014 Open a past version — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openVersion/README.md) | **Analysis** | [Design](../../../design/use-cases/openVersion/README.md) | [Implementation](../../../implementation/use-cases/openVersion/README.md) | [Tests](../../../implementation/use-cases/openVersion/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openVersion/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenVersionView | boundary | The page of a past version. |
| SchemaVersionController | control | Keeps, reads, compares and restores the versions of a schema. |
| WebServiceFunctionController | control | Finds and suggests the functions of Moodle, and counts those that are missing. |
| SchemaVersion | entity | The YAML of a schema as it was at one moment, with who saved it and why. |
| WebServiceFunction | entity | A function of the web services of Moodle that a schema lists: critical when the consumer cannot work without it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `findVersion` answers with none; the view shows the error. |

## Collaboration

![Collaboration](./collaboration.svg)
