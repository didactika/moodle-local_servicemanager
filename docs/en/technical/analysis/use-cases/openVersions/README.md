---
id: UC-013
name: openVersions
title: Open the version history
status: draft
origin: code
sourceOfTruth: code
---

# UC-013 Open the version history — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openVersions/README.md) | **Analysis** | [Design](../../../design/use-cases/openVersions/README.md) | [Implementation](../../../implementation/use-cases/openVersions/README.md) | [Tests](../../../implementation/use-cases/openVersions/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openVersions/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenVersionsView | boundary | The list of versions. |
| SchemaVersionController | control | Keeps, reads, compares and restores the versions of a schema. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |
| SchemaVersion | entity | The YAML of a schema as it was at one moment, with who saved it and why. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SchemaVersionController` answers with the version and no author. |
| A2 | The view narrows what it already has. |
| A3 | `readYaml` does not answer; the view keeps the list. |

## Collaboration

![Collaboration](./collaboration.svg)
