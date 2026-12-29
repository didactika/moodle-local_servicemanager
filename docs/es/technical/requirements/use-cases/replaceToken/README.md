---
id: UC-012
name: replaceToken
title: Crear o sustituir un token
actor: Maintainer
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-010
includes:
extends:
entryPoints:
interface: screens
---

# UC-012 Crear o sustituir un token

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/replaceToken/README.md) | [Diseño](../../../design/use-cases/replaceToken/README.md) | [Implementación](../../../implementation/use-cases/replaceToken/README.md) | [Pruebas](../../../implementation/use-cases/replaceToken/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Responsable |
| Paquete | Esquemas |
| Objetivo | Dar un token a un consumidor, o uno nuevo cuando el anterior se perdió o quedó expuesto. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-010 |
| Entidades del dominio | Token, Schema |

## Contexto

La página de un esquema indica si tiene token, y su botón crea uno o lo sustituye. El valor se muestra una vez y no se puede volver a leer en el plugin. Cuando el sitio fija una duración, la página dice además el día en que caduca.

Cómo se hace: [Crear o sustituir un token](page:guides/administrators/replace-a-token).

## Precondiciones

- El responsable tiene `local/servicemanager:manage`.

## Postcondiciones

- Éxito: el esquema tiene un token nuevo, que se muestra una vez; el anterior ya no funciona.
- Fallo: un mensaje indica que no se pudo crear el token.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Generar token** o **Regenerar token**. | Pide confirmación. |
| 2 | Confirma. | Elimina el token que hubiera, crea uno nuevo y lo muestra en la misma página, con un botón para copiarlo (RN-013). Con una duración fijada, caduca esos días después (RN-022). Lo escribe en el registro del sitio (RN-021). |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El responsable cancela. | Conserva el token que hubiera. | Fin |
| A2 | 2 | El esquema no existe. | Indica que no se pudo guardar el cambio. | Paso 1 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-013 | Un token se muestra una vez, a quien lo creó. Un token nuevo invalida el anterior al momento. Una importación nunca crea ninguno. |
| RN-021 | Lo que se hace con un esquema y con su token se escribe en el registro del sitio, una vez por cada cambio real, con quién lo hizo, el ID del esquema y su versión; nunca un token ni una dirección. |
| RN-022 | Un token caduca solo cuando el sitio fija una duración, que se aplica a los que se crean desde entonces. La comprobación avisa en sus últimos 14 días y es crítica una vez caducado. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| 8f14e45fceea167a5a36dedd4bea2543 | El valor de `Token`; se muestra una vez y solo para copiarlo |
