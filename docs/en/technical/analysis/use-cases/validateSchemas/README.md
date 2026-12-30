---
id: UC-020
name: validateSchemas
title: Validate the stored schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-020 Validate the stored schemas — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/validateSchemas/README.md) | **Analysis** | [Design](../../../design/use-cases/validateSchemas/README.md) | [Implementation](../../../implementation/use-cases/validateSchemas/README.md) | [Tests](../../../implementation/use-cases/validateSchemas/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/validateSchemas/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| Scheduler | boundary | The scheduler of Moodle, which starts the task. |
| ValidateSchemasController | control | Passes every stored schema through the checks of a new one. |
| WebServiceFunctionController | control | Finds and suggests the functions of Moodle, and counts those that are missing. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |
| WebServiceFunction | entity | A function of the web services of Moodle that a schema lists: critical when the consumer cannot work without it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `ValidateSchemasController` counts the schema. |
| A2 | `ValidateSchemasController` writes the warnings. |
| A3 | `ValidateSchemasController` sends nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
