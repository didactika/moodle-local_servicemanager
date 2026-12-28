---
id: UC-017
name: followServiceState
title: Seguir el estado de un servicio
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

# UC-017 Seguir el estado de un servicio

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/followServiceState/README.md) | [Diseño](../../../design/use-cases/followServiceState/README.md) | [Implementación](../../../implementation/use-cases/followServiceState/README.md) | [Pruebas](../../../implementation/use-cases/followServiceState/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema |
| Paquete | Estado |
| Objetivo | Mantener el estado de un esquema igual al de su servicio cuando alguien lo cambia en Moodle. |
| Tipo | Secundario, esencial |
| Nivel | Subfunción |
| Requisito | RF-011 |
| Entidades del dominio | Schema, ExternalService, ServiceUser |

## Contexto

Una persona puede activar o desactivar un servicio externo en la administración de Moodle, sin el plugin. Moodle lo anuncia con el evento `webservice_service_updated`.

Cómo se hace: [Desactivar o eliminar un esquema](page:guides/administrators/disable-or-delete-a-schema).

## Precondiciones

- El servicio lo creó un esquema.

## Postcondiciones

- Éxito: el esquema tiene el estado de su servicio, y su usuario está suspendido o no en consecuencia.
- Fallo: la página del esquema muestra igualmente el estado del servicio; la comprobación diaria ajusta el resto.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Anuncia que cambió un servicio externo. | Recibe el evento y busca el esquema de ese servicio. |
| 2 |  | Da al esquema y a su usuario el estado del servicio (RN-009, RN-014). |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El servicio no es de ningún esquema, o el estado ya es el mismo. | No cambia nada. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-009 | Desactivar un esquema desactiva su servicio y suspende su usuario; no se elimina nada, y el esquema no se comprueba mientras está desactivado. |
| RN-014 | Un esquema está activado o desactivado como lo está su servicio en Moodle. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
