---
id: UC-006
name: openSchemas
title: Open the dashboard of schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Open the dashboard of schemas — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openSchemas/README.md) | **Analysis** | [Design](../../../design/use-cases/openSchemas/README.md) | [Implementation](../../../implementation/use-cases/openSchemas/README.md) | [Tests](../../../implementation/use-cases/openSchemas/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openSchemas/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenSchemasView | boundary | The dashboard: counts, web services and list. |
| OpenSchemasApi | boundary | The web service functions that a script calls. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| WebServiceStateController | control | Reads and changes the state of the web services of the site. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |
| WebServiceState | entity | Whether the web services of the site are on and which protocols answer. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `listSchemas` answers with none; the view offers to create or import. |
| A2 | The view narrows what it already has; it asks for nothing. |
| A3 | `SchemaController` answers with the first 1,000 and the total. |

## Collaboration

![Collaboration](./collaboration.svg)
