---
id: UC-007
name: openSchema
title: Abrir un esquema
actor: Reader, Integration
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-009, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-007 Abrir un esquema

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openSchema/README.md) | [Diseño](../../../design/use-cases/openSchema/README.md) | [Implementación](../../../implementation/use-cases/openSchema/README.md) | [Pruebas](../../../implementation/use-cases/openSchema/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Lector, Integración |
| Paquete | Esquemas |
| Objetivo | Ver en una página qué es un esquema, qué creó y cómo está. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-009, RF-007 |
| Entidades del dominio | Schema, WebServiceFunction, Capability, RoleSettings, ServiceUser, ServiceRole, ExternalService, Token, HealthLog |

## Contexto

La página muestra la información del esquema, sus funciones con las capacidades que necesita cada una, lo que creó con un enlace a Moodle, su acceso, su rol y su última comprobación. Una integración lee un esquema, YAML incluido, con `local_servicemanager_get_schema`.

Cómo se hace: [La página del esquema](page:guides/schema-page).

Cuando la validación nocturna encontró algo, la página muestra además sus mensajes; junto al token, el día en que caduca.

## Precondiciones

- La persona tiene `local/servicemanager:view` o `local/servicemanager:manage`; la cuenta de la integración tiene `local/servicemanager:view`.

## Postcondiciones

- Éxito: se muestra el esquema; las acciones que lo cambian solo aparecen con `local/servicemanager:manage`.
- Fallo: se abre el panel e indica que no se encontró el esquema.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona el nombre de un esquema, o **Ver**. | Lee el esquema, el estado de su servicio (RN-014) y lo que creó, y muestra la página. |
| 2 | Abre las capacidades de una función. | Las enumera en una ventana. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El esquema no existe. | Vuelve al panel y lo indica. | Fin |
| A2 | 1 | A este Moodle le falta una de sus funciones. | La señala y cuenta cuántas faltan. | Paso 2 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-014 | Un esquema está activado o desactivado como lo está su servicio en Moodle. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
