---
id: IMP
status: draft
origin: code
sourceOfTruth: code
---

# Implementación

El [mapa del código](./code-map.md) indica dónde está en el código cada concepto del modelo. Cada caso de uso tiene una ficha con su código y sus pruebas.

Una prueba marcada como «pasa» se ejecutó en las últimas comprobaciones automáticas de la rama. Un flujo sin prueba automática figura como «sin ejecutar».

## Casos de uso

| ID | Caso de uso | Código y pruebas |
| --- | --- | --- |
| UC-001 | Crear un esquema | [ficha](./use-cases/createSchema/README.md) |
| UC-002 | Cambiar un esquema | [ficha](./use-cases/editSchema/README.md) |
| UC-003 | Revertir a una versión anterior | [ficha](./use-cases/rollbackSchema/README.md) |
| UC-004 | Comprobar el estado de los esquemas | [ficha](./use-cases/checkHealth/README.md) |
| UC-005 | Activar o desactivar los servicios web | [ficha](./use-cases/changeWebServicesStatus/README.md) |
| UC-006 | Abrir el panel de esquemas | [ficha](./use-cases/openSchemas/README.md) |
| UC-007 | Abrir un esquema | [ficha](./use-cases/openSchema/README.md) |
| UC-008 | Activar o desactivar un esquema | [ficha](./use-cases/changeSchemaStatus/README.md) |
| UC-009 | Eliminar un esquema | [ficha](./use-cases/deleteSchema/README.md) |
| UC-010 | Importar esquemas | [ficha](./use-cases/importSchemas/README.md) |
| UC-011 | Exportar esquemas | [ficha](./use-cases/exportSchemas/README.md) |
| UC-012 | Crear o sustituir un token | [ficha](./use-cases/replaceToken/README.md) |
| UC-013 | Abrir el historial de versiones | [ficha](./use-cases/openVersions/README.md) |
| UC-014 | Abrir una versión anterior | [ficha](./use-cases/openVersion/README.md) |
| UC-015 | Comparar dos versiones | [ficha](./use-cases/compareVersions/README.md) |
| UC-016 | Abrir las comprobaciones de un esquema | [ficha](./use-cases/openHealthChecks/README.md) |
| UC-017 | Seguir el estado de un servicio | [ficha](./use-cases/followServiceState/README.md) |
| UC-018 | Eliminar las comprobaciones antiguas | [ficha](./use-cases/deleteOldChecks/README.md) |
| UC-019 | Eliminar las versiones antiguas | [ficha](./use-cases/deleteOldVersions/README.md) |
| UC-020 | Validar los esquemas guardados | [ficha](./use-cases/validateSchemas/README.md) |
| UC-021 | Consultar la referencia del YAML | [ficha](./use-cases/openFormatReference/README.md) |
