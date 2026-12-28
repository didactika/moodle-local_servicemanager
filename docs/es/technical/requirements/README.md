---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requisitos

## Índice

- [Visión](./vision.md)
- [Actores](./actors.md)
- [Catálogo de requisitos](./requirements.md)

## Casos de uso

<!-- use-cases:start -->

21 casos de uso, 5 actores.

| ID | Caso de uso | Actor | Paquete | Requisito | Análisis | Diseño | Implementación | Estado |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [Crear un esquema](./use-cases/createSchema/README.md) | [Responsable](./context-maintainer.svg), [Integración](./context-integration.svg) | Esquemas | RF-001, RF-007 | [ficha](../analysis/use-cases/createSchema/README.md) | [ficha](../design/use-cases/createSchema/README.md) | [ficha](../implementation/use-cases/createSchema/README.md) | borrador |
| UC-002 | [Cambiar un esquema](./use-cases/editSchema/README.md) | [Responsable](./context-maintainer.svg), [Integración](./context-integration.svg) | Esquemas | RF-002, RF-007 | [ficha](../analysis/use-cases/editSchema/README.md) | [ficha](../design/use-cases/editSchema/README.md) | [ficha](../implementation/use-cases/editSchema/README.md) | borrador |
| UC-003 | [Revertir a una versión anterior](./use-cases/rollbackSchema/README.md) | [Responsable](./context-maintainer.svg) | Versiones | RF-003 | [ficha](../analysis/use-cases/rollbackSchema/README.md) | [ficha](../design/use-cases/rollbackSchema/README.md) | [ficha](../implementation/use-cases/rollbackSchema/README.md) | borrador |
| UC-004 | [Comprobar el estado de los esquemas](./use-cases/checkHealth/README.md) | [Sistema](./context-system.svg) | Estado | RF-004 | [ficha](../analysis/use-cases/checkHealth/README.md) | [ficha](../design/use-cases/checkHealth/README.md) | [ficha](../implementation/use-cases/checkHealth/README.md) | borrador |
| UC-005 | [Activar o desactivar los servicios web](./use-cases/changeWebServicesStatus/README.md) | [Administrador](./context-administrator.svg) | Estado | RF-008 | [ficha](../analysis/use-cases/changeWebServicesStatus/README.md) | [ficha](../design/use-cases/changeWebServicesStatus/README.md) | [ficha](../implementation/use-cases/changeWebServicesStatus/README.md) | borrador |
| UC-006 | [Abrir el panel de esquemas](./use-cases/openSchemas/README.md) | [Lector](./context-reader.svg), [Integración](./context-integration.svg) | Esquemas | RF-009, RF-007 | [ficha](../analysis/use-cases/openSchemas/README.md) | [ficha](../design/use-cases/openSchemas/README.md) | [ficha](../implementation/use-cases/openSchemas/README.md) | borrador |
| UC-007 | [Abrir un esquema](./use-cases/openSchema/README.md) | [Lector](./context-reader.svg), [Integración](./context-integration.svg) | Esquemas | RF-009, RF-007 | [ficha](../analysis/use-cases/openSchema/README.md) | [ficha](../design/use-cases/openSchema/README.md) | [ficha](../implementation/use-cases/openSchema/README.md) | borrador |
| UC-008 | [Activar o desactivar un esquema](./use-cases/changeSchemaStatus/README.md) | [Responsable](./context-maintainer.svg) | Esquemas | RF-005 | [ficha](../analysis/use-cases/changeSchemaStatus/README.md) | [ficha](../design/use-cases/changeSchemaStatus/README.md) | [ficha](../implementation/use-cases/changeSchemaStatus/README.md) | borrador |
| UC-009 | [Eliminar un esquema](./use-cases/deleteSchema/README.md) | [Responsable](./context-maintainer.svg), [Integración](./context-integration.svg) | Esquemas | RF-005, RF-007 | [ficha](../analysis/use-cases/deleteSchema/README.md) | [ficha](../design/use-cases/deleteSchema/README.md) | [ficha](../implementation/use-cases/deleteSchema/README.md) | borrador |
| UC-010 | [Importar esquemas](./use-cases/importSchemas/README.md) | [Responsable](./context-maintainer.svg) | Intercambio | RF-005 | [ficha](../analysis/use-cases/importSchemas/README.md) | [ficha](../design/use-cases/importSchemas/README.md) | [ficha](../implementation/use-cases/importSchemas/README.md) | borrador |
| UC-011 | [Exportar esquemas](./use-cases/exportSchemas/README.md) | [Lector](./context-reader.svg), [Responsable](./context-maintainer.svg) | Intercambio | RF-005 | [ficha](../analysis/use-cases/exportSchemas/README.md) | [ficha](../design/use-cases/exportSchemas/README.md) | [ficha](../implementation/use-cases/exportSchemas/README.md) | borrador |
| UC-012 | [Crear o sustituir un token](./use-cases/replaceToken/README.md) | [Responsable](./context-maintainer.svg) | Esquemas | RF-010 | [ficha](../analysis/use-cases/replaceToken/README.md) | [ficha](../design/use-cases/replaceToken/README.md) | [ficha](../implementation/use-cases/replaceToken/README.md) | borrador |
| UC-013 | [Abrir el historial de versiones](./use-cases/openVersions/README.md) | [Lector](./context-reader.svg), [Responsable](./context-maintainer.svg) | Versiones | RF-006 | [ficha](../analysis/use-cases/openVersions/README.md) | [ficha](../design/use-cases/openVersions/README.md) | [ficha](../implementation/use-cases/openVersions/README.md) | borrador |
| UC-014 | [Abrir una versión anterior](./use-cases/openVersion/README.md) | [Lector](./context-reader.svg), [Responsable](./context-maintainer.svg) | Versiones | RF-006 | [ficha](../analysis/use-cases/openVersion/README.md) | [ficha](../design/use-cases/openVersion/README.md) | [ficha](../implementation/use-cases/openVersion/README.md) | borrador |
| UC-015 | [Comparar dos versiones](./use-cases/compareVersions/README.md) | [Lector](./context-reader.svg), [Responsable](./context-maintainer.svg) | Versiones | RF-006 | [ficha](../analysis/use-cases/compareVersions/README.md) | [ficha](../design/use-cases/compareVersions/README.md) | [ficha](../implementation/use-cases/compareVersions/README.md) | borrador |
| UC-016 | [Abrir las comprobaciones de un esquema](./use-cases/openHealthChecks/README.md) | [Lector](./context-reader.svg) | Estado | RF-004 | [ficha](../analysis/use-cases/openHealthChecks/README.md) | [ficha](../design/use-cases/openHealthChecks/README.md) | [ficha](../implementation/use-cases/openHealthChecks/README.md) | borrador |
| UC-017 | [Seguir el estado de un servicio](./use-cases/followServiceState/README.md) | [Sistema](./context-system.svg) | Estado | RF-011 | [ficha](../analysis/use-cases/followServiceState/README.md) | [ficha](../design/use-cases/followServiceState/README.md) | [ficha](../implementation/use-cases/followServiceState/README.md) | borrador |
| UC-018 | [Eliminar las comprobaciones antiguas](./use-cases/deleteOldChecks/README.md) | [Sistema](./context-system.svg) | Estado | RF-012 | [ficha](../analysis/use-cases/deleteOldChecks/README.md) | [ficha](../design/use-cases/deleteOldChecks/README.md) | [ficha](../implementation/use-cases/deleteOldChecks/README.md) | borrador |
| UC-019 | [Eliminar las versiones antiguas](./use-cases/deleteOldVersions/README.md) | [Sistema](./context-system.svg) | Versiones | RF-012 | [ficha](../analysis/use-cases/deleteOldVersions/README.md) | [ficha](../design/use-cases/deleteOldVersions/README.md) | [ficha](../implementation/use-cases/deleteOldVersions/README.md) | borrador |
| UC-020 | [Validar los esquemas guardados](./use-cases/validateSchemas/README.md) | [Sistema](./context-system.svg) | Estado | RF-013 | [ficha](../analysis/use-cases/validateSchemas/README.md) | [ficha](../design/use-cases/validateSchemas/README.md) | [ficha](../implementation/use-cases/validateSchemas/README.md) | borrador |
| UC-021 | [Consultar la referencia del YAML](./use-cases/openFormatReference/README.md) | [Lector](./context-reader.svg) | Esquemas | RF-014 | [ficha](../analysis/use-cases/openFormatReference/README.md) | [ficha](../design/use-cases/openFormatReference/README.md) | [ficha](../implementation/use-cases/openFormatReference/README.md) | borrador |

### Diagrama de casos de uso

![Casos de uso](./use-case-overview.svg)

### Por actor

#### Administrador

![Administrador](./use-cases-administrator.svg)

#### Integración

![Integración](./use-cases-integration.svg)

#### Responsable

![Responsable](./use-cases-maintainer.svg)

#### Lector

![Lector](./use-cases-reader.svg)

#### Sistema

![Sistema](./use-cases-system.svg)

### Por paquete

#### Esquemas

![Esquemas](./use-cases-package_schemas.svg)

#### Versiones

![Versiones](./use-cases-package_versions.svg)

#### Estado

![Estado](./use-cases-package_health.svg)

#### Intercambio

![Intercambio](./use-cases-package_exchange.svg)

<!-- use-cases:end -->

## Convenciones

- El diagrama de contexto de un actor muestra las situaciones en que puede encontrarse; cada flecha es un caso de uso.
- La especificación de un caso de uso es una conversación entre el actor y el sistema: una línea gruesa es el flujo principal, una discontinua una alternativa y una de puntos un abandono. Los códigos `A1`, `A2`... son los de sus flujos alternativos.
