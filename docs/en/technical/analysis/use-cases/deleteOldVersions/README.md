---
id: UC-019
name: deleteOldVersions
title: Delete the old versions
status: draft
origin: code
sourceOfTruth: code
---

# UC-019 Delete the old versions — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOldVersions/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteOldVersions/README.md) | [Implementation](../../../implementation/use-cases/deleteOldVersions/README.md) | [Tests](../../../implementation/use-cases/deleteOldVersions/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteOldVersions/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Scheduler | boundary | The scheduler of Moodle, which starts the task. |
| DeleteOldVersionsController | control | Deletes the versions over the limit of each schema. |
| SiteSettings | entity | The settings of the plugin: who is told, whether the schemas are checked, and how long checks and versions are kept. |
| SchemaVersion | entity | The YAML of a schema as it was at one moment, with who saved it and why. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `DeleteOldVersionsController` stops after reading the settings. |

## Collaboration

![Collaboration](./collaboration.svg)

## Notes

The versions count by date, so the current version of a schema that was rolled back can be one of those deleted; the schema keeps its own YAML.
