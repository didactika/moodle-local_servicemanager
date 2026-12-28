---
id: ANA
status: draft
origin: code
sourceOfTruth: code
---

# Análisis

## Clases de análisis

Cada caso de uso tiene una vista; los que también puede iniciar un script tienen una API, y los del sistema empiezan en su planificador o sus eventos. Cada concepto principal tiene un control que es el único que lo cambia. Una vista habla con los controles, nunca con los conceptos.

![Clases de análisis](./class-diagram.svg)

### Esquemas

![Clases de análisis que listan los esquemas](./class-diagram-schemas.svg)

![Clases de análisis de la página de un esquema](./class-diagram-schemas-detail.svg)

![Clases de análisis que cambian los esquemas](./class-diagram-schemas-changes.svg)

### Versiones

![Clases de análisis de Versiones](./class-diagram-versions.svg)

### Estado

![Clases de análisis del estado de los servicios](./class-diagram-health.svg)

![Clases de análisis que inicia el planificador](./class-diagram-health-scheduler.svg)

### Intercambio

![Clases de análisis de Intercambio](./class-diagram-exchange.svg)

## Realizaciones de casos de uso

| ID | Caso de uso | Colaboración |
| --- | --- | --- |
| UC-001 | [Crear un esquema](./use-cases/createSchema/README.md) | [colaboración](./use-cases/createSchema/collaboration.svg) |
| UC-002 | [Cambiar un esquema](./use-cases/editSchema/README.md) | [colaboración](./use-cases/editSchema/collaboration.svg) |
| UC-003 | [Revertir a una versión anterior](./use-cases/rollbackSchema/README.md) | [colaboración](./use-cases/rollbackSchema/collaboration.svg) |
| UC-004 | [Comprobar el estado de los esquemas](./use-cases/checkHealth/README.md) | [colaboración](./use-cases/checkHealth/collaboration.svg) |
| UC-005 | [Activar o desactivar los servicios web](./use-cases/changeWebServicesStatus/README.md) | [colaboración](./use-cases/changeWebServicesStatus/collaboration.svg) |
| UC-006 | [Abrir el panel de esquemas](./use-cases/openSchemas/README.md) | [colaboración](./use-cases/openSchemas/collaboration.svg) |
| UC-007 | [Abrir un esquema](./use-cases/openSchema/README.md) | [colaboración](./use-cases/openSchema/collaboration.svg) |
| UC-008 | [Activar o desactivar un esquema](./use-cases/changeSchemaStatus/README.md) | [colaboración](./use-cases/changeSchemaStatus/collaboration.svg) |
| UC-009 | [Eliminar un esquema](./use-cases/deleteSchema/README.md) | [colaboración](./use-cases/deleteSchema/collaboration.svg) |
| UC-010 | [Importar esquemas](./use-cases/importSchemas/README.md) | [colaboración](./use-cases/importSchemas/collaboration.svg) |
| UC-011 | [Exportar esquemas](./use-cases/exportSchemas/README.md) | [colaboración](./use-cases/exportSchemas/collaboration.svg) |
| UC-012 | [Crear o sustituir un token](./use-cases/replaceToken/README.md) | [colaboración](./use-cases/replaceToken/collaboration.svg) |
| UC-013 | [Abrir el historial de versiones](./use-cases/openVersions/README.md) | [colaboración](./use-cases/openVersions/collaboration.svg) |
| UC-014 | [Abrir una versión anterior](./use-cases/openVersion/README.md) | [colaboración](./use-cases/openVersion/collaboration.svg) |
| UC-015 | [Comparar dos versiones](./use-cases/compareVersions/README.md) | [colaboración](./use-cases/compareVersions/collaboration.svg) |
| UC-016 | [Abrir las comprobaciones de un esquema](./use-cases/openHealthChecks/README.md) | [colaboración](./use-cases/openHealthChecks/collaboration.svg) |
| UC-017 | [Seguir el estado de un servicio](./use-cases/followServiceState/README.md) | [colaboración](./use-cases/followServiceState/collaboration.svg) |
| UC-018 | [Eliminar las comprobaciones antiguas](./use-cases/deleteOldChecks/README.md) | [colaboración](./use-cases/deleteOldChecks/collaboration.svg) |
| UC-019 | [Eliminar las versiones antiguas](./use-cases/deleteOldVersions/README.md) | [colaboración](./use-cases/deleteOldVersions/collaboration.svg) |
| UC-020 | [Validar los esquemas guardados](./use-cases/validateSchemas/README.md) | [colaboración](./use-cases/validateSchemas/collaboration.svg) |
| UC-021 | [Consultar la referencia del YAML](./use-cases/openFormatReference/README.md) | [colaboración](./use-cases/openFormatReference/collaboration.svg) |
