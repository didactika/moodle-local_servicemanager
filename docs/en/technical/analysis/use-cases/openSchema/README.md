---
id: UC-007
name: openSchema
title: Open a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-007 Open a schema — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openSchema/README.md) | **Analysis** | [Design](../../../design/use-cases/openSchema/README.md) | [Implementation](../../../implementation/use-cases/openSchema/README.md) | [Tests](../../../implementation/use-cases/openSchema/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openSchema/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenSchemaView | boundary | The page of a schema. |
| OpenSchemaApi | boundary | The web service functions that a script calls. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| WebServiceFunctionController | control | Finds and suggests the functions of Moodle, and counts those that are missing. |
| ExternalServiceController | control | Creates, adjusts, suspends and removes the user, the role and the service of a schema. |
| HealthLogController | control | Reads the checks of a schema. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |
| WebServiceFunction | entity | A function of the web services of Moodle that a schema lists: critical when the consumer cannot work without it. |
| ServiceUser | entity | The user of Moodle with which the consumer calls. |
| ServiceRole | entity | The role of that user, only with the capabilities its functions need and the extra ones. |
| ExternalService | entity | The external service of Moodle with the functions the consumer may call and the users authorised on it. |
| HealthLog | entity | The result of one check of a schema. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `findSchema` answers with none; the view goes to the dashboard. |
| A2 | `WebServiceFunctionController` says which functions exist. |

## Collaboration

![Collaboration](./collaboration.svg)
