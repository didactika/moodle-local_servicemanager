---
id: UC-009
name: deleteSchema
title: Eliminar un esquema
actor: Maintainer, Integration
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-009 Eliminar un esquema

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/deleteSchema/README.md) | [Diseño](../../../design/use-cases/deleteSchema/README.md) | [Implementación](../../../implementation/use-cases/deleteSchema/README.md) | [Pruebas](../../../implementation/use-cases/deleteSchema/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Responsable, Integración |
| Paquete | Esquemas |
| Objetivo | Quitar un servicio web con todo lo que creó. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-005, RF-007 |
| Entidades del dominio | Schema, SchemaVersion, HealthLog, ServiceUser, ServiceRole, ExternalService, Token |

## Contexto

**Eliminar** está en la página de un esquema, en el menú de su fila y en la barra de los esquemas elegidos. Una integración llama a `local_servicemanager_delete_schema`. Desinstalar el plugin elimina todos los esquemas del mismo modo.

Cómo se hace: [Desactivar o eliminar un esquema](page:guides/administrators/disable-or-delete-a-schema).

## Precondiciones

- La persona o la cuenta de la integración tiene `local/servicemanager:manage`.

## Postcondiciones

- Éxito: el esquema, sus versiones, sus comprobaciones, el resultado de su validación, su token, su servicio, su rol y su usuario ya no existen.
- Fallo: no se elimina nada y se muestra el motivo.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Eliminar** en un esquema. | Pide confirmación. |
| 2 | Confirma. Lo escribe en el registro del sitio (RN-021). | Elimina el token, el servicio, el rol y el usuario, y después el resultado de la validación, las comprobaciones, las versiones y el esquema. |
| 3 |  | Abre el panel y lo indica. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El responsable cancela. | No elimina nada. | Fin |
| A2 | 1 | El responsable elige varios esquemas en el panel. | Pregunta una vez y los elimina uno a uno; uno que falla no detiene a los demás. | Paso 3 |
| A3 | 1 | El esquema no existe. | Indica que no se encontró. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-021 | Lo que se hace con un esquema y con su token se escribe en el registro del sitio, una vez por cada cambio real, con quién lo hizo, el ID del esquema y su versión; nunca un token ni una dirección. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
