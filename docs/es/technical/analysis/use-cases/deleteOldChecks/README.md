---
id: UC-018
name: deleteOldChecks
title: Eliminar las comprobaciones antiguas
status: draft
origin: code
sourceOfTruth: code
---

# UC-018 Eliminar las comprobaciones antiguas — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteOldChecks/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteOldChecks/README.md) | [Implementación](../../../implementation/use-cases/deleteOldChecks/README.md) | [Pruebas](../../../implementation/use-cases/deleteOldChecks/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteOldChecks/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| Scheduler | frontera | El planificador de Moodle, que inicia la tarea. |
| DeleteOldChecksController | control | Elimina las comprobaciones más antiguas que la conservación. |
| SiteSettings | entidad | Los ajustes del plugin: a quién se avisa, si se comprueban los esquemas, y cuánto se conservan las comprobaciones y las versiones. |
| HealthLog | entidad | El resultado de una comprobación de un esquema. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `DeleteOldChecksController` se detiene tras leer los ajustes. |

## Colaboración

![Colaboración](./collaboration.svg)
