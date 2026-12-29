---
id: UC-004
name: checkHealth
title: Check the health of the schemas
actor: System
package: Health
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: api
---

# UC-004 Check the health of the schemas

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/checkHealth/README.md) | [Design](../../../design/use-cases/checkHealth/README.md) | [Implementation](../../../implementation/use-cases/checkHealth/README.md) | [Tests](../../../implementation/use-cases/checkHealth/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System |
| Package | Health |
| Goal | Find what stopped working in a service before its consumer does, and tell whoever is responsible. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-004 |
| Domain entities | Schema, HealthLog, WebServiceFunction, ServiceUser, ExternalService, Token, SiteSettings |

## Context

Someone can delete a user, turn a service off or uninstall a plugin that a function needs. A scheduled task looks at every enabled schema each day at 07:00 and mails a report.

How it is done: [Health checks](page:guides/health-checks).

## Preconditions

- The cron of Moodle runs.

## Postconditions

- Success: each enabled schema has a status and a new check in its log, and the report was sent when the notification level asks for it (RN-015).
- Failure: a schema whose YAML cannot be read is critical, with the reason.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Starts the task at its time. | Gives each schema the state its service has in Moodle (RN-014). |
| 2 |  | Checks the functions, the user, the service and the token of each enabled schema. |
| 3 |  | Keeps the worst status (RN-008) in the schema, and the check with its findings in the log. |
| 4 |  | Mails the report to the addresses of the settings and to the administrators. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The health check is off in the settings. | Checks nothing and mails nothing. | End |
| A2 | 2 | The stored YAML cannot be read. | Leaves the schema as critical with the reason. | Step 3 |
| A3 | 4 | The notification level does not ask for the report, or nobody is to receive it. | Mails nothing. | End |
| A4 | 2 | The schema is disabled. | Leaves it out (RN-009); it keeps its last status. | Step 2 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-008 | A schema takes the worst status of its functions, its user, its service and its token: healthy, warning or critical. |
| RN-009 | Disabling a schema disables its service and suspends its user; nothing is deleted, and the schema is not checked while it is disabled. |
| RN-014 | A schema is enabled or disabled as its service is in Moodle. |
| RN-015 | With the level **Critical** the report is sent only when a schema is critical, with everything that was found; with **Warning**, when there is anything to say; with **All**, always. |
| RN-022 | A token expires only when the site sets a lifetime, which applies to those made from then on. The check warns in its last 14 days and is critical once it has expired. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
