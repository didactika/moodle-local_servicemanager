---
id: UC-011
name: exportSchemas
title: Export schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-011 Export schemas — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/exportSchemas/README.md) | **Analysis** | [Design](../../../design/use-cases/exportSchemas/README.md) | [Implementation](../../../implementation/use-cases/exportSchemas/README.md) | [Tests](../../../implementation/use-cases/exportSchemas/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/exportSchemas/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ExportSchemasView | boundary | The buttons that download a file. |
| ExchangeFileController | control | Reads the files that arrive and writes those that leave. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |
| ExchangeFile | entity | The YAML file, or the ZIP with several, that carries schemas between sites. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `ExchangeFileController` puts every schema in one file. |
| A2 | `ExchangeFileController` puts the chosen ones in one file. |
| A3 | `SchemaController` answers with none; the view says so. |

## Collaboration

![Collaboration](./collaboration.svg)
