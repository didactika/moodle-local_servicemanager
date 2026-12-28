---
id: UC-003
name: rollbackSchema
title: Restore an earlier version
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Restore an earlier version — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/rollbackSchema/README.md) | **Analysis** | [Design](../../../design/use-cases/rollbackSchema/README.md) | [Implementation](../../../implementation/use-cases/rollbackSchema/README.md) | [Tests](../../../implementation/use-cases/rollbackSchema/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/rollbackSchema/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| RollbackSchemaView | boundary | The history and its confirmation. |
| SchemaVersionController | control | Keeps, reads, compares and restores the versions of a schema. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| ExternalServiceController | control | Creates, adjusts, suspends and removes the user, the role and the service of a schema. |
| SchemaVersion | entity | The YAML of a schema as it was at one moment, with who saved it and why. |
| ServiceRole | entity | The role of that user, only with the capabilities its functions need and the extra ones. |
| ExternalService | entity | The external service of Moodle with the functions the consumer may call and the users authorised on it. |
| ServiceUser | entity | The user of Moodle with which the consumer calls. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view closes the window; nothing was asked for. |
| A2 | `SchemaVersionController` refuses it after `find`. |
| A3 | `SchemaController` refuses it in `restoreSchema`; `SchemaVersionController` already kept the backup. |

## Collaboration

![Collaboration](./collaboration.svg)

## Notes

After a rollback the current version is an old row of the history, so the next backup and the retention of versions count it by its date.
