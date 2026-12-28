---
id: UC-010
name: importSchemas
title: Import schemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Import schemas — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/importSchemas/README.md) | **Analysis** | [Design](../../../design/use-cases/importSchemas/README.md) | [Implementation](../../../implementation/use-cases/importSchemas/README.md) | [Tests](../../../implementation/use-cases/importSchemas/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/importSchemas/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ImportSchemasView | boundary | The form of the import and its result. |
| ExchangeFileController | control | Reads the files that arrive and writes those that leave. |
| SchemaController | control | Reads, creates and changes schemas, after checking what they say. |
| ExchangeFile | entity | The YAML file, or the ZIP with several, that carries schemas between sites. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |
| SchemaVersion | entity | The YAML of a schema as it was at one moment, with who saved it and why. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view asks for the file. |
| A2 | `ExchangeFileController` counts it as skipped. |
| A3 | `ExchangeFileController` calls `editSchema`. |
| A4 | `ExchangeFileController` writes the free ID and name in the YAML before `createSchema`. |
| A5 | `ExchangeFileController` keeps the reason and goes on. |

## Collaboration

![Collaboration](./collaboration.svg)

## Notes

Creating and updating a schema go on as in [UC-001](../createSchema/README.md) and [UC-002](../editSchema/README.md).
