---
id: UC-010
name: importSchemas
title: Import schemas
actor: Maintainer
package: Exchange
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: screens
---

# UC-010 Import schemas

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/importSchemas/README.md) | [Design](../../../design/use-cases/importSchemas/README.md) | [Implementation](../../../implementation/use-cases/importSchemas/README.md) | [Tests](../../../implementation/use-cases/importSchemas/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Maintainer |
| Package | Exchange |
| Goal | Create or update schemas from the files of another site. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-005 |
| Domain entities | ExchangeFile, Schema, SchemaVersion |

## Context

**Import Schemas** takes one YAML file or a ZIP with several, and one choice for the IDs that already exist. Each schema is handled on its own and no token is made.

How it is done: [Import and export](page:guides/administrators/import-and-export).

## Preconditions

- The maintainer has `local/servicemanager:manage`.

## Postconditions

- Success: a page says, schema by schema, which were imported, updated or skipped.
- Failure: each schema that failed is listed with its reason; the others are imported.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Chooses a file and what to do when the ID exists, and selects **Import**. | Reads the YAML file, or each YAML file of the ZIP. |
| 2 |  | Checks each schema (RN-001) and creates it with its resources, without a token (RN-013). |
| 3 |  | Shows the result of each one. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | No file was chosen. | Asks for it. | Step 1 |
| A2 | 2 | The ID exists and the choice is **Skip**. | Leaves the schema of the site as it is. | Step 3 |
| A3 | 2 | The ID exists and the choice is **Overwrite**. | Updates the schema of the site, with the rules of a change (RN-004, RN-012). | Step 3 |
| A4 | 2 | The ID exists and the choice is **Rename**. | Creates another schema with a free ID, and a free name when the name is taken (RN-016). | Step 3 |
| A5 | 2 | A schema is not valid, or the file cannot be opened or has no YAML. | Counts it as failed with its reason and goes on. | Step 3 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | The ID and the name of a schema are unique, because the names of its user, its role and its service come from them. |
| RN-004 | A change of the definition is a new version: the one written when it was never used and is not lower than the latest; otherwise the latest with its last number raised by one. A change of only the name, the maintainer or the description keeps the version. A schema without a version starts at 1.0.0. |
| RN-012 | The additional users are authorised on the service. Whoever is removed from the list loses it, also with an import or a rollback; whoever was authorised by hand in Moodle keeps it, and so does the service user. |
| RN-013 | A token is shown once, to whoever made it. A new token invalidates the previous one at once. An import never makes one. |
| RN-016 | **Rename** adds `.imported` to the ID, then `.imported1`, `.imported2`, until it is free. The name gets `(imported)`, then `(imported 2)`, only when it is taken. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| Import File | `ExchangeFile.schemas` |
| When schema ID exists | A parameter of the import; it is not stored. |
