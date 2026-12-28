---
id: UC-017
name: followServiceState
title: Follow the state of a service
status: draft
origin: code
sourceOfTruth: code
---

# UC-017 Follow the state of a service — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/followServiceState/README.md) | **Analysis** | [Design](../../../design/use-cases/followServiceState/README.md) | [Implementation](../../../implementation/use-cases/followServiceState/README.md) | [Tests](../../../implementation/use-cases/followServiceState/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/followServiceState/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| MoodleEvents | boundary | What Moodle announces. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| ExternalServiceController | control | Creates, adjusts, suspends and removes the user, the role and the service of a schema. |
| ExternalService | entity | The external service of Moodle with the functions the consumer may call and the users authorised on it. |
| ServiceUser | entity | The user of Moodle with which the consumer calls. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `SchemaController` compares both states and stops. |

## Collaboration

![Collaboration](./collaboration.svg)
