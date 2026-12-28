---
id: UC-015
name: compareVersions
title: Compare two versions
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Compare two versions — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/compareVersions/README.md) | **Analysis** | [Design](../../../design/use-cases/compareVersions/README.md) | [Implementation](../../../implementation/use-cases/compareVersions/README.md) | [Tests](../../../implementation/use-cases/compareVersions/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/compareVersions/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| CompareVersionsView | boundary | The comparison and its navigator. |
| SchemaVersionController | control | Keeps, reads, compares and restores the versions of a schema. |
| SchemaVersion | entity | The YAML of a schema as it was at one moment, with who saved it and why. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view does not ask for the comparison. |
| A2 | `compareVersions` answers without differences. |
| A3 | `find` answers with none; the view shows the error. |

## Collaboration

![Collaboration](./collaboration.svg)
