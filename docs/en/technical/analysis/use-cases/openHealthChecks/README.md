---
id: UC-016
name: openHealthChecks
title: Open the health checks of a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Open the health checks of a schema — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openHealthChecks/README.md) | **Analysis** | [Design](../../../design/use-cases/openHealthChecks/README.md) | [Implementation](../../../implementation/use-cases/openHealthChecks/README.md) | [Tests](../../../implementation/use-cases/openHealthChecks/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openHealthChecks/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenHealthChecksView | boundary | The log of the checks of a schema. |
| HealthLogController | control | Reads the checks of a schema. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |
| HealthLog | entity | The result of one check of a schema. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `listChecks` answers with none and a total of zero. |
| A2 | `listChecks` answers with none and the counts of each status. |
| A3 | `HealthLogController` puts a valid value in its place. |

## Collaboration

![Collaboration](./collaboration.svg)
