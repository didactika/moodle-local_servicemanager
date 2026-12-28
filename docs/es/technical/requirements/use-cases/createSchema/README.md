---
id: UC-001
name: createSchema
title: Crear un esquema
actor: Maintainer, Integration
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001, RF-007
includes:
extends:
entryPoints:
interface: screens
---

# UC-001 Crear un esquema

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/createSchema/README.md) | [Diseño](../../../design/use-cases/createSchema/README.md) | [Implementación](../../../implementation/use-cases/createSchema/README.md) | [Pruebas](../../../implementation/use-cases/createSchema/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Responsable, Integración |
| Paquete | Esquemas |
| Objetivo | Tener listo un servicio web para un consumidor a partir de la descripción de lo que necesita. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-001, RF-007 |
| Entidades del dominio | Schema, SchemaVersion, WebServiceFunction, Capability, RoleSettings, AdditionalUser, ServiceUser, ServiceRole, ExternalService, Token |

## Contexto

**Nuevo esquema** abre un formulario con dos pestañas, **Formulario guiado** y **Editor YAML**. Los dos terminan en el mismo YAML y pasan las mismas comprobaciones. Una integración envía el YAML a `local_servicemanager_create_schema`.

Cómo se hace: [Crear un esquema](page:guides/administrators/create-a-schema).

## Precondiciones

- La persona o la cuenta de la integración tiene `local/servicemanager:manage`.

## Postcondiciones

- Éxito: el esquema existe, activado, con su usuario del servicio, su rol, su servicio externo y, si se pidió, su token; su primera versión está en el historial.
- Fallo: no se crea nada y se muestra el motivo.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Nuevo esquema**. | Abre el formulario guiado. |
| 2 | Escribe el ID y el nombre, y elige las funciones, el acceso y el rol. | Sugiere funciones, capacidades, plugins y usuarios mientras la persona escribe. |
| 3 | Selecciona **Crear esquema**. | Comprueba el esquema (RN-001, RN-002, RN-019). |
| 4 |  | Crea el usuario del servicio, el rol con sus capacidades (RN-018), el servicio externo con sus funciones y el token, y autoriza a los usuarios adicionales (RN-012). |
| 5 |  | Abre la página del esquema y muestra el token una sola vez (RN-013). |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El responsable elige el editor YAML o **Revisar como YAML**. | Muestra el YAML, con lo ya rellenado si viene del formulario guiado. | Paso 3 |
| A2 | 3 | El esquema tiene un error: el ID o el nombre están en uso, falta una función crítica, un rol no existe o el YAML no es válido. | Indica cuál es y conserva lo escrito. | Paso 2 |
| A3 | 4 | Algo falla mientras se crean los recursos. | Quita lo que ya se había creado (RN-003) e indica por qué. | Paso 2 |
| A4 | 4 | No se encuentra una función opcional, un plugin, una capacidad o un usuario adicional. | Crea el esquema con el estado **Advertencia** y enumera lo que falta. | Paso 5 |
| A5 | 2 | El responsable cancela. | Vuelve al panel. | Fin |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | El ID y el nombre de un esquema son únicos, porque de ellos salen los nombres de su usuario, su rol y su servicio. |
| RN-002 | Una función crítica que el sitio no tiene, una función repetida y un rol que no existe son errores: el esquema no se guarda. Una función opcional, un plugin, una capacidad o un usuario adicional que no se encuentra solo avisa. |
| RN-003 | Todo lo que crea un esquema nuevo se elimina cuando falla alguna parte. |
| RN-012 | Los usuarios adicionales están autorizados en el servicio. Quien se quita de la lista pierde la autorización, también con una importación o una reversión; quien se autorizó a mano en Moodle la conserva, y el usuario del servicio también. |
| RN-013 | Un token se muestra una vez, a quien lo creó. Un token nuevo invalida el anterior al momento. Una importación nunca crea ninguno. |
| RN-018 | El rol tiene las capacidades que declaran sus funciones, las adicionales, y `webservice/rest:use` y `webservice/soap:use`. |
| RN-019 | Un ID solo tiene letras, dígitos y puntos, y como máximo 50 caracteres. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| ID del esquema | `Schema.schema_id` |
| Funciones obligatorias | `WebServiceFunction.critical` |
| Funciones opcionales | `WebServiceFunction.critical` |
| Usuarios adicionales | `AdditionalUser.email` |
| Generar el token automáticamente | Un parámetro de la creación; no se guarda. |
