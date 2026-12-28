---
id: UC-012
name: replaceToken
title: Make or replace a token
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Make or replace a token — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/replaceToken/README.md) | **Analysis** | [Design](../../../design/use-cases/replaceToken/README.md) | [Implementation](../../../implementation/use-cases/replaceToken/README.md) | [Tests](../../../implementation/use-cases/replaceToken/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/replaceToken/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ReplaceTokenView | boundary | The row of the token on the page of a schema. |
| TokenController | control | Makes, replaces and removes the token of a service. |
| Schema | entity | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. |
| Token | entity | The secret that the consumer sends with each call. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view closes the window; nothing was asked for. |
| A2 | `TokenController` refuses it; the view says so. |

## Collaboration

![Collaboration](./collaboration.svg)
