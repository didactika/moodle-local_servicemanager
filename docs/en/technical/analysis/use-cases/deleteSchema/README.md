---
id: UC-009
name: deleteSchema
title: Delete a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Delete a schema — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteSchema/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteSchema/README.md) | [Implementation](../../../implementation/use-cases/deleteSchema/README.md) | [Tests](../../../implementation/use-cases/deleteSchema/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteSchema/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DeleteSchemaView | boundary | The confirmation and the bar of the dashboard. |
| DeleteSchemaApi | boundary | The web service functions that a script calls. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| ExternalServiceController | control | Creates, adjusts, suspends and removes the user, the role and the service of a schema. |
| TokenController | control | Makes, replaces and removes the token of a service. |
| Token | entity | The secret that the consumer sends with each call. |
| ExternalService | entity | The external service of Moodle with the functions the consumer may call and the users authorised on it. |
| ServiceRole | entity | The role of that user, only with the capabilities its functions need and the extra ones. |
| ServiceUser | entity | The user of Moodle with which the consumer calls. |
| HealthLog | entity | The result of one check of a schema. |
| SchemaVersion | entity | The YAML of a schema as it was at one moment, with who saved it and why. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view goes back without asking anything. |
| A2 | `SchemaController` deletes each one and counts those that failed. |
| A3 | `deleteSchema` answers that it is not there. |

## Collaboration

![Collaboration](./collaboration.svg)
