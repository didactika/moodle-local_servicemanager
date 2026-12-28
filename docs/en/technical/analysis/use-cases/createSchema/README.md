---
id: UC-001
name: createSchema
title: Create a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Create a schema — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createSchema/README.md) | **Analysis** | [Design](../../../design/use-cases/createSchema/README.md) | [Implementation](../../../implementation/use-cases/createSchema/README.md) | [Tests](../../../implementation/use-cases/createSchema/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/createSchema/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| CreateSchemaView | boundary | The form with its two tabs. |
| CreateSchemaApi | boundary | The web service functions that a script calls. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| WebServiceFunctionController | control | Finds and suggests the functions of Moodle, and counts those that are missing. |
| ExternalServiceController | control | Creates, adjusts, suspends and removes the user, the role and the service of a schema. |
| TokenController | control | Makes, replaces and removes the token of a service. |
| SchemaVersionController | control | Keeps, reads, compares and restores the versions of a schema. |
| WebServiceFunction | entity | A function of the web services of Moodle that a schema lists: critical when the consumer cannot work without it. |
| ServiceUser | entity | The user of Moodle with which the consumer calls. |
| ServiceRole | entity | The role of that user, only with the capabilities its functions need and the extra ones. |
| ExternalService | entity | The external service of Moodle with the functions the consumer may call and the users authorised on it. |
| Token | entity | The secret that the consumer sends with each call. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |
| SchemaVersion | entity | The YAML of a schema as it was at one moment, with who saved it and why. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view asks for the YAML of what was filled in and shows it; nothing is stored. |
| A2 | `SchemaController` refuses it in `validateSchema`; the view keeps what was written. |
| A3 | `ExternalServiceController` answers with `discardResources`. |
| A4 | `SchemaController` gathers the warnings of the checks and of the additional users. |
| A5 | The view goes back without asking anything. |

## Collaboration

![Collaboration](./collaboration.svg)

## Notes

The suggestions are only a help: a name that nobody suggested can be written, and the checks decide.
