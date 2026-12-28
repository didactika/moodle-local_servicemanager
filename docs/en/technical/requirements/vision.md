---
id: VIS
status: draft
origin: code
sourceOfTruth: code
---

# Vision

## Problem

A Moodle site gives web services to the systems around it. By hand, each one means a user, a role, a list of capabilities, an external service, its functions and a token, and nothing says later whether they still match what was meant, who changed them or whether they still work.

## Users

- Site administrators, who describe the service of each consumer and answer for it.
- Managers, who look at the state of the services.
- Developers, who keep the schemas with scripts.

## Goals

- A service is ready from one description, with only the permissions it needs.
- A change of the description changes the service, and any earlier version can come back.
- Whoever answers for a service knows that it broke before its consumer says so.
- A schema goes from one site to another with a file.

How success is measured is not known yet: Q-001.

## Out of scope

- Writing web service functions: a schema uses those of Moodle and of the plugins installed.
- Counting or limiting the calls of a consumer.
- The external services that were not created by a schema.
- Carrying tokens between sites.
