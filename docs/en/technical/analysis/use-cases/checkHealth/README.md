---
id: UC-004
name: checkHealth
title: Check the health of the schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Check the health of the schemas — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/checkHealth/README.md) | **Analysis** | [Design](../../../design/use-cases/checkHealth/README.md) | [Implementation](../../../implementation/use-cases/checkHealth/README.md) | [Tests](../../../implementation/use-cases/checkHealth/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/checkHealth/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Scheduler | boundary | The scheduler of Moodle, which starts the task. |
| SiteMail | boundary | The mail of the site. |
| CheckHealthController | control | Checks every schema, keeps the result and sends the report. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| WebServiceFunctionController | control | Finds and suggests the functions of Moodle, and counts those that are missing. |
| ExternalServiceController | control | Creates, adjusts, suspends and removes the user, the role and the service of a schema. |
| SiteSettings | entity | The settings of the plugin: who is told, whether the schemas are checked, and how long checks and versions are kept. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |
| WebServiceFunction | entity | A function of the web services of Moodle that a schema lists: critical when the consumer cannot work without it. |
| ServiceUser | entity | The user of Moodle with which the consumer calls. |
| ExternalService | entity | The external service of Moodle with the functions the consumer may call and the users authorised on it. |
| Token | entity | The secret that the consumer sends with each call. |
| HealthLog | entity | The result of one check of a schema. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `CheckHealthController` stops after the first step. |
| A2 | `inspectSchema` answers with the critical status and the reason. |
| A3 | `CheckHealthController` does not call `SiteMail`. |
| A4 | `CheckHealthController` goes on to the next schema. |

## Collaboration

![Collaboration](./collaboration.svg)
