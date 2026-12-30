---
id: UC-015
name: compareVersions
title: Comparar dos versiones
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

# UC-015 Comparar dos versiones

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/compareVersions/README.md) | [Diseño](../../../design/use-cases/compareVersions/README.md) | [Implementación](../../../implementation/use-cases/compareVersions/README.md) | [Pruebas](../../../implementation/use-cases/compareVersions/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Lector, Responsable |
| Paquete | Versiones |
| Objetivo | Saber qué cambió entre dos versiones de un esquema. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-006 |
| Entidades del dominio | SchemaVersion |

## Contexto

**Qué cambió** dice las diferencias en términos del esquema; debajo están las líneas de las dos versiones, lado a lado o juntas.

Cómo se hace: [Versiones y comparación](page:guides/versions-and-comparison).

## Precondiciones

- La página necesita `local/servicemanager:view` o `local/servicemanager:manage`, igual que el historial que lleva a ella.
- El historial tiene dos versiones.

## Postcondiciones

- Éxito: se enumeran los cambios de las funciones, las capacidades, los usuarios, los plugins y el rol, y se señala cada línea que cambió.
- Fallo: un error indica que no se encontró una de las versiones.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Elige dos versiones en el historial. | Muestra la barra con **Comparar versiones**. |
| 2 | Selecciona **Comparar versiones**. | Muestra qué cambió, de la más antigua a la más reciente, y las líneas. |
| 3 | Cambia la vista, o va de un cambio al siguiente. | Pliega o abre las líneas que no cambiaron y va al cambio elegido. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Solo se elige una versión, o una tercera. | Mantiene el botón desactivado, o rechaza la tercera. | Paso 1 |
| A2 | 2 | Las dos versiones son idénticas. | Lo indica. | Fin |
| A3 | 2 | No se encontró una de las versiones. | Muestra un error. | Fin |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)

| Campo | Va a |
| --- | --- |
| Solo los cambios | Una opción de la página; no se guarda. |
