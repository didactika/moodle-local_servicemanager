---
id: UC-008
name: changeSchemaStatus
title: Enable or disable a schema
status: draft
origin: code
sourceOfTruth: code
---

# UC-008 Enable or disable a schema — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeSchemaStatus/README.md) | **Analysis** | [Design](../../../design/use-cases/changeSchemaStatus/README.md) | [Implementation](../../../implementation/use-cases/changeSchemaStatus/README.md) | [Tests](../../../implementation/use-cases/changeSchemaStatus/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/changeSchemaStatus/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ChangeSchemaStatusView | boundary | The button of the page and the bar of the dashboard. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| ExternalServiceController | control | Creates, adjusts, suspends and removes the user, the role and the service of a schema. |
| ExternalService | entity | The external service of Moodle with the functions the consumer may call and the users authorised on it. |
| ServiceUser | entity | The user of Moodle with which the consumer calls. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SchemaController` changes each one in turn. |
| A2 | `SchemaController` refuses it; the view says so. |

## Collaboration

![Collaboration](./collaboration.svg)
