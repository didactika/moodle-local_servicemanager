---
id: UC-003
name: rollbackSchema
title: Revertir a una versión anterior
actor: Maintainer
package: Versions
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: screens
---

# UC-003 Revertir a una versión anterior

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/rollbackSchema/README.md) | [Diseño](../../../design/use-cases/rollbackSchema/README.md) | [Implementación](../../../implementation/use-cases/rollbackSchema/README.md) | [Pruebas](../../../implementation/use-cases/rollbackSchema/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Responsable |
| Paquete | Versiones |
| Objetivo | Devolver un esquema, y lo que creó, a una versión anterior. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-003 |
| Entidades del dominio | Schema, SchemaVersion, ServiceUser, ServiceRole, ExternalService, AdditionalUser |

## Contexto

**Revertir** está en todas las versiones del historial menos en la actual.

Cómo se hace: [Versiones y comparación](page:guides/versions-and-comparison).

## Precondiciones

- El responsable tiene `local/servicemanager:manage`.
- El historial tiene una versión que no es la actual.

## Postcondiciones

- Éxito: el esquema, su rol, su servicio, sus funciones y sus usuarios adicionales son los de la versión elegida.
- Fallo: el esquema se queda como estaba y un mensaje lo indica; no se conserva ninguna copia de seguridad.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Revertir** en una versión. | Pide confirmación. |
| 2 | Confirma. | Anota el estado que deja, para conservarlo si la reversión sale bien y no es el más reciente del historial (RN-006). |
| 3 |  | Comprueba el YAML de esa versión con el sitio (RN-002), lo devuelve al esquema con su número (RN-007) y ajusta los recursos, incluidos los usuarios adicionales (RN-012). |
| 4 |  | Muestra el historial con la nueva versión actual, sin una fila para la propia reversión. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El responsable cancela. | No cambia nada. | Fin |
| A2 | 2 | La versión no es de este esquema, o ya no existe. | La rechaza. | Paso 1 |
| A3 | 3 | La versión ya no es válida en este sitio: falta una función crítica o un rol. | La rechaza; no se conserva ninguna copia. | Paso 1 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-002 | Una función crítica que el sitio no tiene, una función repetida y un rol que no existe son errores: el esquema no se guarda. Una función opcional, un plugin, una capacidad o un usuario adicional que no se encuentra solo avisa. |
| RN-006 | Una reversión que sale bien conserva el estado que deja, salvo que ese estado sea la versión más reciente del historial. |
| RN-007 | Solo una reversión lleva un esquema a una versión inferior. |
| RN-012 | Los usuarios adicionales están autorizados en el servicio. Quien se quita de la lista pierde la autorización, también con una importación o una reversión; quien se autorizó a mano en Moodle la conserva, y el usuario del servicio también. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
