---
id: UC-012
name: replaceToken
title: Crear o sustituir un token
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Crear o sustituir un token — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/replaceToken/README.md) | **Análisis** | [Diseño](../../../design/use-cases/replaceToken/README.md) | [Implementación](../../../implementation/use-cases/replaceToken/README.md) | [Pruebas](../../../implementation/use-cases/replaceToken/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/replaceToken/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ReplaceTokenView | frontera | La fila del token en la página de un esquema. |
| TokenController | control | Crea, sustituye y elimina el token de un servicio. |
| Schema | entidad | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. |
| Token | entidad | El secreto que el consumidor envía con cada llamada. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista cierra la ventana; no se pidió nada. |
| A2 | `TokenController` lo rechaza; la vista lo indica. |

## Colaboración

![Colaboración](./collaboration.svg)
