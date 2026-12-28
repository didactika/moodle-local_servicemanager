---
id: UC-005
name: changeWebServicesStatus
title: Turn the web services on or off
actor: Administrator
package: Health
status: draft
origin: code
sourceOfTruth: code
requirement: RF-008
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 Turn the web services on or off

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/changeWebServicesStatus/README.md) | [Design](../../../design/use-cases/changeWebServicesStatus/README.md) | [Implementation](../../../implementation/use-cases/changeWebServicesStatus/README.md) | [Tests](../../../implementation/use-cases/changeWebServicesStatus/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Health |
| Goal | Make the web services of the site, or one protocol, answer or stop answering. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-008 |
| Domain entities | WebServiceState |

## Context

A schema can be right and not answer because the web services of the site are off, or on without a protocol. The dashboard says so, and whoever can change the configuration of the site changes it there.

How it is done: [The dashboard](page:guides/dashboard).

## Preconditions

- The administrator has `moodle/site:config`; the dashboard needs `local/servicemanager:view` or `local/servicemanager:manage` too.

## Postconditions

- Success: the setting has its new value, the log of the configuration has the change, and the dashboard says so.
- Failure: nothing changes and a message says so.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Selects **Enable web services**, or a protocol. | Writes the setting as the administration of Moodle does (RN-010). |
| 2 |  | Shows the new state in the dashboard, with a message. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The administrator selects **Turn off web services**. | Asks for confirmation, since every web service of the site stops answering. | Step 1 |
| A2 | 1 | The change is refused, or the protocol does not exist. | Says that it could not be saved. | Step 1 |
| A3 | 1 | The person cannot change the configuration of the site. | Shows the state without buttons that change it. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-010 | The web services of the site and their protocols are changed only by whoever has `moodle/site:config`, and each change is in the log of the configuration of Moodle. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
