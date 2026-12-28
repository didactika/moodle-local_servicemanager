---
id: UC-008
name: changeSchemaStatus
title: Activar o desactivar un esquema
actor: Maintainer
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: screens
---

# UC-008 Activar o desactivar un esquema

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/changeSchemaStatus/README.md) | [Diseño](../../../design/use-cases/changeSchemaStatus/README.md) | [Implementación](../../../implementation/use-cases/changeSchemaStatus/README.md) | [Pruebas](../../../implementation/use-cases/changeSchemaStatus/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Responsable |
| Paquete | Esquemas |
| Objetivo | Detener un servicio web durante un tiempo, o hacer que vuelva a responder, sin perderlo. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-005 |
| Entidades del dominio | Schema, ServiceUser, ExternalService |

## Contexto

**Desactivar** y **Activar** están en la página de un esquema, en el menú de su fila y en la barra de los esquemas elegidos.

Cómo se hace: [Desactivar o eliminar un esquema](page:guides/administrators/disable-or-delete-a-schema).

## Precondiciones

- El responsable tiene `local/servicemanager:manage`.

## Postcondiciones

- Éxito: el servicio externo queda desactivado y el usuario del servicio suspendido, o los dos vuelven; no se elimina nada.
- Fallo: no cambia nada y un mensaje lo indica.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Desactivar** o **Activar** en la página de un esquema. | Cambia el servicio externo y su usuario (RN-009). |
| 2 |  | Muestra el estado nuevo en la misma página, con un mensaje. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El responsable elige los esquemas en el panel. | Los cambia todos, carga de nuevo el panel e indica cuántos. | Fin |
| A2 | 1 | El cambio se rechaza: el esquema no existe o falta la capacidad. | Indica que no se pudo guardar. | Paso 1 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-009 | Desactivar un esquema desactiva su servicio y suspende su usuario; no se elimina nada, y el esquema no se comprueba mientras está desactivado. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
