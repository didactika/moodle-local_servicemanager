---
id: UC-016
name: openHealthChecks
title: Abrir las comprobaciones de un esquema
actor: Reader
package: Health
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: screens
---

# UC-016 Abrir las comprobaciones de un esquema

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openHealthChecks/README.md) | [Diseño](../../../design/use-cases/openHealthChecks/README.md) | [Implementación](../../../implementation/use-cases/openHealthChecks/README.md) | [Pruebas](../../../implementation/use-cases/openHealthChecks/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Lector |
| Paquete | Estado |
| Objetivo | Saber cómo ha estado un esquema y qué se encontró cada vez. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-004 |
| Entidades del dominio | HealthLog, Schema |

## Contexto

La página de un esquema muestra su última comprobación. **Ver todas las comprobaciones de estado** abre el registro, que se lee del servidor página a página.

Cómo se hace: [Comprobaciones de estado](page:guides/health-checks).

## Precondiciones

- El lector tiene `local/servicemanager:view` o `local/servicemanager:manage`.

## Postcondiciones

- Éxito: se muestran las comprobaciones, la más reciente primero, con su hora, su estado y lo que encontraron.
- Fallo: se abre el panel e indica que no se encontró el esquema.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Ver todas las comprobaciones de estado**. | Muestra las doce primeras comprobaciones y cuántas hay de cada estado. |
| 2 | Elige un estado, una página o cuántas filas. | Lee esas comprobaciones y las muestra. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El esquema nunca se comprobó. | Lo indica. | Fin |
| A2 | 2 | Ninguna comprobación tiene ese estado. | Lo indica y mantiene los estados. | Paso 2 |
| A3 | 2 | La dirección pide un estado, una página o un tamaño que no existe. | Muestra todos los estados, la última página o doce filas. | Paso 2 |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| Filas por página | Un parámetro de la dirección, `perpage`; no se guarda |
