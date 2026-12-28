---
id: UC-017
name: followServiceState
title: Follow the state of a service
actor: System
package: Health
status: draft
origin: code
sourceOfTruth: code
requirement: RF-011
includes:
extends:
entryPoints:
interface: api
---

# UC-017 Follow the state of a service

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/followServiceState/README.md) | [Design](../../../design/use-cases/followServiceState/README.md) | [Implementation](../../../implementation/use-cases/followServiceState/README.md) | [Tests](../../../implementation/use-cases/followServiceState/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System |
| Package | Health |
| Goal | Keep the state of a schema equal to that of its service when someone changes it in Moodle. |
| Type | Secondary, essential |
| Level | Subfunction |
| Requirement | RF-011 |
| Domain entities | Schema, ExternalService, ServiceUser |

## Context

A person can enable or disable an external service in the administration of Moodle, without the plugin. Moodle announces it with the event `webservice_service_updated`.

How it is done: [Disable or delete a schema](page:guides/administrators/disable-or-delete-a-schema).

## Preconditions

- The service was created by a schema.

## Postconditions

- Success: the schema has the state of its service, and its user is suspended or not to match.
- Failure: the page of the schema still shows the state of the service; the daily check brings the rest in line.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Announces that an external service changed. | Receives the event and finds the schema of that service. |
| 2 |  | Gives the schema and its user the state of the service (RN-009, RN-014). |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The service is of no schema, or the state is already the same. | Changes nothing. | End |

## Business rules

| ID | Rule |
| --- | --- |
| RN-009 | Disabling a schema disables its service and suspends its user; nothing is deleted, and the schema is not checked while it is disabled. |
| RN-014 | A schema is enabled or disabled as its service is in Moodle. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
