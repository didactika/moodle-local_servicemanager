---
id: UC-002
name: editSchema
title: Change a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Change a schema — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/editSchema/README.md) | **Analysis** | [Design](../../../design/use-cases/editSchema/README.md) | [Implementation](../../../implementation/use-cases/editSchema/README.md) | [Tests](../../../implementation/use-cases/editSchema/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/editSchema/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| EditSchemaView | boundary | The form, filled in with the schema. |
| EditSchemaApi | boundary | The web service functions that a script calls. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| ExternalServiceController | control | Creates, adjusts, suspends and removes the user, the role and the service of a schema. |
| SchemaVersionController | control | Keeps, reads, compares and restores the versions of a schema. |
| TokenController | control | Makes, replaces and removes the token of a service. |
| SchemaVersion | entity | The YAML of a schema as it was at one moment, with who saved it and why. |
| ServiceUser | entity | The user of Moodle with which the consumer calls. |
| ServiceRole | entity | The role of that user, only with the capabilities its functions need and the extra ones. |
| ExternalService | entity | The external service of Moodle with the functions the consumer may call and the users authorised on it. |
| Token | entity | The secret that the consumer sends with each call. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SchemaController` refuses it in `validateSchema`. |
| A2 | `SchemaController` compares it with the stored one and changes nothing. |
| A3 | `SchemaVersionController` answers with the next version. |
| A4 | `SchemaVersionController` answers with the same version and keeps no row. |
| A5 | `ExternalServiceController` creates what is gone; `TokenController` moves the token to the new service. |
| A6 | The view goes back without asking anything. |

## Collaboration

![Collaboration](./collaboration.svg)

## Notes

The version is kept in the history before the resources are brought in line, and nothing wraps both steps.
