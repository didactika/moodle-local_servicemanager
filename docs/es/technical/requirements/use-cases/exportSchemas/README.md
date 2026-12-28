---
id: UC-011
name: exportSchemas
title: Exportar esquemas
actor: Reader, Maintainer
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

# UC-011 Exportar esquemas

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/exportSchemas/README.md) | [Diseño](../../../design/use-cases/exportSchemas/README.md) | [Implementación](../../../implementation/use-cases/exportSchemas/README.md) | [Pruebas](../../../implementation/use-cases/exportSchemas/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Lector, Responsable |
| Paquete | Intercambio |
| Objetivo | Sacar del sitio uno o varios esquemas como ficheros. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-005 |
| Entidades del dominio | Schema, ExchangeFile, AdditionalUser |

## Contexto

**Exportar** da un esquema en YAML, **Exportar todo** todos en un ZIP, y la barra de los esquemas elegidos da esos en un ZIP. Los ficheros tienen el YAML guardado: sin tokens, pero con las direcciones de los usuarios adicionales.

Cómo se hace: [Importar y exportar](page:guides/administrators/import-and-export).

## Precondiciones

- El lector tiene `local/servicemanager:view` o `local/servicemanager:manage`; la barra de los esquemas elegidos necesita `local/servicemanager:manage`.

## Postcondiciones

- Éxito: el navegador descarga el fichero.
- Fallo: no se descarga nada y se muestra el motivo.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Selecciona **Exportar** en un esquema. | Envía su YAML, con el nombre de su ID. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El lector selecciona **Exportar todo**. | Envía un ZIP con un fichero YAML por esquema y `manifest.json`. | Fin |
| A2 | 1 | El responsable elige esquemas en el panel y selecciona **Exportar**. | Envía un ZIP con esos. | Fin |
| A3 | 1 | El esquema no existe, o no hay ninguno. | Lo indica. | Fin |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
