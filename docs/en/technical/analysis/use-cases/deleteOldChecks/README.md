---
id: UC-018
name: deleteOldChecks
title: Delete the old health checks
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Delete the old health checks — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteOldChecks/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteOldChecks/README.md) | [Implementation](../../../implementation/use-cases/deleteOldChecks/README.md) | [Tests](../../../implementation/use-cases/deleteOldChecks/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteOldChecks/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Scheduler | boundary | The scheduler of Moodle, which starts the task. |
| DeleteOldChecksController | control | Deletes the checks older than the retention. |
| SiteSettings | entity | The settings of the plugin: who is told, whether the schemas are checked, and how long checks and versions are kept. |
| HealthLog | entity | The result of one check of a schema. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `DeleteOldChecksController` stops after reading the settings. |

## Collaboration

![Collaboration](./collaboration.svg)
