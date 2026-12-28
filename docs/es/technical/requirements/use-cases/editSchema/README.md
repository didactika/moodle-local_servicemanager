---
id: UC-002
name: editSchema
title: Cambiar un esquema
actor: Maintainer, Integration
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 Cambiar un esquema

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/editSchema/README.md) | [Diseño](../../../design/use-cases/editSchema/README.md) | [Implementación](../../../implementation/use-cases/editSchema/README.md) | [Pruebas](../../../implementation/use-cases/editSchema/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Responsable, Integración |
| Paquete | Esquemas |
| Objetivo | Cambiar lo que puede hacer un servicio y ajustar a ello lo que creó el esquema. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-002, RF-007 |
| Entidades del dominio | Schema, SchemaVersion, WebServiceFunction, Capability, RoleSettings, AdditionalUser, ServiceUser, ServiceRole, ExternalService, Token |

## Contexto

**Editar** abre el formulario de un esquema nuevo, relleno. El ID se muestra pero no se puede cambiar. Una integración envía el YAML completo a `local_servicemanager_update_schema`.

Cómo se hace: [Editar un esquema](page:guides/administrators/edit-a-schema).

## Precondiciones

- La persona o la cuenta de la integración tiene `local/servicemanager:manage`.
- El esquema existe.

## Postcondiciones

- Éxito: el esquema, su usuario, su rol, su servicio y sus funciones coinciden con lo escrito, y un cambio de la definición es una versión nueva.
- Fallo: el esquema no se guarda y se muestra el motivo.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Editar** en un esquema. | Abre el formulario con lo que dice el esquema. |
| 2 | Cambia los campos o el YAML y selecciona **Guardar cambios**. | Comprueba el esquema (RN-001, RN-002, RN-005). |
| 3 |  | Calcula la versión (RN-004) y la conserva en el historial. |
| 4 |  | Ajusta el usuario, el rol (RN-018), el servicio y sus funciones; quien se quitó de los usuarios adicionales pierde la autorización (RN-012). |
| 5 |  | Abre la página del esquema. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El esquema tiene un error, o su ID es otro. | Indica cuál es y conserva lo escrito. | Paso 2 |
| A2 | 2 | Lo escrito dice lo mismo que el esquema. | Lo conserva como estaba, comentarios incluidos, y lo indica. | Fin |
| A3 | 3 | La versión ya se usó, está vacía o es inferior a la última. | Guarda la siguiente e indica cuál. | Paso 4 |
| A4 | 3 | Solo cambió el nombre, el responsable o la descripción. | Mantiene la versión y no añade ninguna fila al historial. | Paso 4 |
| A5 | 4 | Alguien eliminó el usuario, el rol o el servicio en Moodle. | Lo crea de nuevo; un servicio creado de nuevo recibe el token que quedaba. | Paso 5 |
| A6 | 2 | El responsable cancela. | Vuelve a la página del esquema. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | El ID y el nombre de un esquema son únicos, porque de ellos salen los nombres de su usuario, su rol y su servicio. |
| RN-002 | Una función crítica que el sitio no tiene, una función repetida y un rol que no existe son errores: el esquema no se guarda. Una función opcional, un plugin, una capacidad o un usuario adicional que no se encuentra solo avisa. |
| RN-004 | Un cambio de la definición es una versión nueva: la escrita cuando nunca se usó y no es inferior a la última; si no, la última con su último número aumentado en uno. Un cambio solo del nombre, el responsable o la descripción mantiene la versión. Un esquema sin versión empieza en la 1.0.0. |
| RN-005 | El ID de un esquema no cambia nunca. |
| RN-012 | Los usuarios adicionales están autorizados en el servicio. Quien se quita de la lista pierde la autorización, también con una importación o una reversión; quien se autorizó a mano en Moodle la conserva, y el usuario del servicio también. |
| RN-018 | El rol tiene las capacidades que declaran sus funciones, las adicionales, y `webservice/rest:use` y `webservice/soap:use`. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| ID del esquema | `Schema.schema_id` |
| Funciones obligatorias | `WebServiceFunction.critical` |
| Usuarios adicionales | `AdditionalUser.email` |
