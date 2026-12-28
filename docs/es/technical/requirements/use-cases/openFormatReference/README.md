---
id: UC-021
name: openFormatReference
title: Consultar la referencia del YAML
actor: Reader
package: Schemas
status: draft
origin: code
sourceOfTruth: code
requirement: RF-014
includes:
extends:
entryPoints:
interface: screens
---

# UC-021 Consultar la referencia del YAML

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/openFormatReference/README.md) | [Diseño](../../../design/use-cases/openFormatReference/README.md) | [Implementación](../../../implementation/use-cases/openFormatReference/README.md) | [Pruebas](../../../implementation/use-cases/openFormatReference/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Lector |
| Paquete | Esquemas |
| Objetivo | Saber qué campos tiene un esquema, y partir de un ejemplo. |
| Tipo | Secundario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-014 |
| Entidades del dominio | Schema, WebServiceFunction, RoleSettings |

## Contexto

La página describe las secciones de un esquema, sus campos y los nombres de lo que crea, y ofrece un ejemplo completo para descargar.

Cómo se hace: [Referencia YAML](page:reference/yaml).

## Precondiciones

- El lector tiene `local/servicemanager:view` o `local/servicemanager:manage`.

## Postcondiciones

- Éxito: se muestra la referencia, o se descarga el ejemplo.
- Fallo: sin la capacidad se rechaza la página.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Documentación** y **Referencia del esquema YAML**. | Muestra los campos de cada sección, y cuáles son obligatorios. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El lector quiere un fichero del que partir. | Descarga un esquema de ejemplo. | Fin |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
