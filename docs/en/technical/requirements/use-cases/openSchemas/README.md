---
id: UC-006
name: openSchemas
title: Open the dashboard of schemas
actor: Reader, Integration
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-006 Open the dashboard of schemas

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/openSchemas/README.md) | [Design](../../../design/use-cases/openSchemas/README.md) | [Implementation](../../../implementation/use-cases/openSchemas/README.md) | [Tests](../../../implementation/use-cases/openSchemas/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Reader, Integration |
| Package | Schemas |
| Goal | Know which web services exist, whether they are healthy, and find one. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-009, RF-007 |
| Domain entities | Schema, WebServiceState |

## Context

A schema that the nightly validation found wrong carries a badge, and the list can be filtered by that result.

The dashboard says how many schemas are healthy, how the web services of the site are, and lists the schemas. Its search and its filters work in the browser over the first 1,000 schemas. An integration reads the list with `local_servicemanager_get_schemas`.

How it is done: [The dashboard](page:guides/dashboard).

## Preconditions

- The person has `local/servicemanager:view` or `local/servicemanager:manage`; the account of the integration has `local/servicemanager:view`.

## Postconditions

- Success: the schemas that match are shown, twelve on a page at first.
- Failure: without the capability the page is refused.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens **Dashboard**. | Shows the count of each status, the state of the web services and the schemas by name. The state of each one is that of its service (RN-014). |
| 2 | Types in the search, or chooses a status or a period. | Leaves the schemas that match (RN-011) and keeps what was asked in the address. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | There are no schemas yet. | Says so and, to whoever can manage them, offers **New schema** and **Import Schemas**. | End |
| A2 | 2 | No schema matches. | Says so and offers to clear the search and every filter. | Step 1 |
| A3 | 1 | The site has more than 1,000 schemas. | Lists the first 1,000 by name and says so. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-011 | A search finds the schemas that have every word in their name, ID or version. The statuses, the state and the period of the last change narrow it further. |
| RN-014 | A schema is enabled or disabled as its service is in Moodle. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| Search name... | A search over `Schema.name`, `Schema.schema_id` and `Schema.version`; it is kept in the address. |
| Status | `Schema.status` |
| Last Modified | The date of the last change of `Schema` |
