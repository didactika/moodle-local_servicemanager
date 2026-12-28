---
id: UC-018
name: deleteOldChecks
title: Eliminar las comprobaciones antiguas
actor: System
package: Health
status: draft
origin: code
sourceOfTruth: code
requirement: RF-012
includes:
extends:
entryPoints:
interface: api
---

# UC-018 Eliminar las comprobaciones antiguas

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteOldChecks/README.md) | [Diseño](../../../design/use-cases/deleteOldChecks/README.md) | [Implementación](../../../implementation/use-cases/deleteOldChecks/README.md) | [Pruebas](../../../implementation/use-cases/deleteOldChecks/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema |
| Paquete | Estado |
| Objetivo | Conservar el registro de las comprobaciones durante el tiempo que eligió el sitio. |
| Tipo | Secundario, esencial |
| Nivel | Subfunción |
| Requisito | RF-012 |
| Entidades del dominio | HealthLog, SiteSettings |

## Contexto

Una tarea programada se ejecuta una vez al día y elimina las comprobaciones de más de 30 días, salvo que los ajustes indiquen otra cosa.

Cómo se hace: [Ajustes](page:reference/settings).

## Precondiciones

- El cron de Moodle se ejecuta.

## Postcondiciones

- Éxito: ninguna comprobación es más antigua de lo que permite el ajuste (RN-017).
- Fallo: no se elimina nada y el registro de la tarea indica por qué.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Inicia la tarea a su hora. | Lee el ajuste y elimina las comprobaciones más antiguas. |
| 2 |  | Escribe cuántas en el registro de la tarea. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | La limpieza está desactivada. | No elimina nada y lo indica en el registro de la tarea. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-017 | Las comprobaciones se conservan 30 días y cada esquema conserva sus 10 versiones más recientes, salvo que los ajustes indiquen otra cosa o desactiven la limpieza. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
