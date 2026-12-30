---
id: UC-014
name: openVersion
title: Abrir una versión anterior
actor: Reader, Maintainer
package: Versions
status: draft
origin: code
sourceOfTruth: code
requirement: RF-006
includes:
extends:
entryPoints:
interface: screens
---

# UC-014 Abrir una versión anterior

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openVersion/README.md) | [Diseño](../../../design/use-cases/openVersion/README.md) | [Implementación](../../../implementation/use-cases/openVersion/README.md) | [Pruebas](../../../implementation/use-cases/openVersion/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Lector, Responsable |
| Paquete | Versiones |
| Objetivo | Ver un esquema como era en una versión. |
| Tipo | Secundario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-006 |
| Entidades del dominio | SchemaVersion, WebServiceFunction, Capability, RoleSettings |

## Contexto

La página es la de un esquema sin acciones, recursos, token ni comprobaciones: solo lo que decía el YAML de esa versión.

Cómo se hace: [Versiones y comparación](page:guides/versions-and-comparison).

## Precondiciones

- La página necesita `local/servicemanager:view` o `local/servicemanager:manage`, igual que el historial que lleva a ella.

## Postcondiciones

- Éxito: se muestra la versión y no se puede cambiar nada.
- Fallo: un error indica que no se encontró la versión.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Ver** en una versión del historial. | Lee el YAML de esa versión y muestra sus datos, funciones, acceso y rol. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | La conservación de versiones la eliminó, o nunca existió. | Indica que no se encontró. | Fin |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
