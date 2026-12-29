---
id: UC-012
name: replaceToken
title: Make or replace a token
actor: Maintainer
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: screens
---

# UC-012 Make or replace a token

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/replaceToken/README.md) | [Design](../../../design/use-cases/replaceToken/README.md) | [Implementation](../../../implementation/use-cases/replaceToken/README.md) | [Tests](../../../implementation/use-cases/replaceToken/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Maintainer |
| Package | Schemas |
| Goal | Give a consumer a token, or a new one when the old one was lost or exposed. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-010 |
| Domain entities | Token, Schema |

## Context

The page of a schema says whether it has a token, and its button makes one or replaces it. The value is shown once and cannot be read again in the plugin. When the site sets a lifetime, the page also says the day the token expires.

How it is done: [Make or replace a token](page:guides/administrators/replace-a-token).

## Preconditions

- The maintainer has `local/servicemanager:manage`.

## Postconditions

- Success: the schema has a new token, shown once; the one before no longer works.
- Failure: a message says that the token could not be made.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Generate Token** or **Regenerate Token**. | Asks for confirmation. |
| 2 | Confirms. | Deletes the token there was, makes a new one and shows it on the same page, with a button to copy it (RN-013). With a lifetime set, it expires that many days later (RN-022). Writes it to the log of the site (RN-021). |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The maintainer cancels. | Keeps the token there was. | End |
| A2 | 2 | The schema does not exist. | Says that the change could not be saved. | Step 1 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-013 | A token is shown once, to whoever made it. A new token invalidates the previous one at once. An import never makes one. |
| RN-021 | What is done to a schema and to its token is written to the log of the site, once for each real change, with who did it, the ID of the schema and its version; never a token or an address. |
| RN-022 | A token expires only when the site sets a lifetime, which applies to those made from then on. The check warns in its last 14 days and is critical once it has expired. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)

| Field | Goes to |
| --- | --- |
| 8f14e45fceea167a5a36dedd4bea2543 | The value of `Token`; shown once and only to be copied |
