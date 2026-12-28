---
id: UC-005
name: changeWebServicesStatus
title: Turn the web services on or off
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Turn the web services on or off — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/changeWebServicesStatus/README.md) | **Analysis** | [Design](../../../design/use-cases/changeWebServicesStatus/README.md) | [Implementation](../../../implementation/use-cases/changeWebServicesStatus/README.md) | [Tests](../../../implementation/use-cases/changeWebServicesStatus/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/changeWebServicesStatus/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ChangeWebServicesStatusView | boundary | The strip of the web services on the dashboard. |
| WebServiceStateController | control | Reads and changes the state of the web services of the site. |
| WebServiceState | entity | Whether the web services of the site are on and which protocols answer. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view asks before calling `changeState`. |
| A2 | `WebServiceStateController` refuses it; the view says so. |
| A3 | The view offers no buttons. |

## Collaboration

![Collaboration](./collaboration.svg)
