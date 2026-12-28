---
id: UC-010
name: importSchemas
title: Importar esquemas
actor: Maintainer
package: Exchange
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: screens
---

# UC-010 Importar esquemas

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/importSchemas/README.md) | [Diseño](../../../design/use-cases/importSchemas/README.md) | [Implementación](../../../implementation/use-cases/importSchemas/README.md) | [Pruebas](../../../implementation/use-cases/importSchemas/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Responsable |
| Paquete | Intercambio |
| Objetivo | Crear o actualizar esquemas a partir de los ficheros de otro sitio. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-005 |
| Entidades del dominio | ExchangeFile, Schema, SchemaVersion |

## Contexto

**Importar esquemas** admite un fichero YAML o un ZIP con varios, y una opción para los ID que ya existen. Cada esquema se trata por separado y no se crea ningún token.

Cómo se hace: [Importar y exportar](page:guides/administrators/import-and-export).

## Precondiciones

- El responsable tiene `local/servicemanager:manage`.

## Postcondiciones

- Éxito: una página indica, esquema por esquema, cuáles se importaron, se actualizaron o se omitieron.
- Fallo: cada esquema que falló aparece con su motivo; los demás se importan.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Elige un fichero y qué hacer cuando el ID existe, y selecciona **Importar**. | Lee el fichero YAML, o cada fichero YAML del ZIP. |
| 2 |  | Comprueba cada esquema (RN-001) y lo crea con sus recursos, sin token (RN-013). |
| 3 |  | Muestra el resultado de cada uno. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | No se eligió ningún fichero. | Lo pide. | Paso 1 |
| A2 | 2 | El ID existe y la opción es **Omitir**. | Deja el esquema del sitio como está. | Paso 3 |
| A3 | 2 | El ID existe y la opción es **Sobrescribir**. | Actualiza el esquema del sitio, con las reglas de un cambio (RN-004, RN-012). | Paso 3 |
| A4 | 2 | El ID existe y la opción es **Renombrar**. | Crea otro esquema con un ID libre, y un nombre libre cuando el nombre está en uso (RN-016). | Paso 3 |
| A5 | 2 | Un esquema no es válido, o el fichero no se puede abrir o no tiene YAML. | Lo cuenta como fallido con su motivo y sigue. | Paso 3 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | El ID y el nombre de un esquema son únicos, porque de ellos salen los nombres de su usuario, su rol y su servicio. |
| RN-004 | Un cambio de la definición es una versión nueva: la escrita cuando nunca se usó y no es inferior a la última; si no, la última con su último número aumentado en uno. Un cambio solo del nombre, el responsable o la descripción mantiene la versión. Un esquema sin versión empieza en la 1.0.0. |
| RN-012 | Los usuarios adicionales están autorizados en el servicio. Quien se quita de la lista pierde la autorización, también con una importación o una reversión; quien se autorizó a mano en Moodle la conserva, y el usuario del servicio también. |
| RN-013 | Un token se muestra una vez, a quien lo creó. Un token nuevo invalida el anterior al momento. Una importación nunca crea ninguno. |
| RN-016 | **Renombrar** añade `.imported` al ID, después `.imported1`, `.imported2`, hasta que queda libre. El nombre recibe `(imported)`, después `(imported 2)`, solo cuando está en uso. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| Archivo de importación | `ExchangeFile.schemas` |
| Cuando el ID del esquema ya existe | Un parámetro de la importación; no se guarda. |
