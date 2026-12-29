---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Diseño

## Arquitectura

Web Service Manager es un plugin local de Moodle con tres capas:

- **Puntos de entrada**: las páginas de `pages/`, once funciones de servicio web, tres formularios, cuatro tareas programadas, un observador de eventos, y los componentes React de las páginas, con un módulo AMD para las sugerencias de los formularios.
- **Servicios**: `schema\manager` cambia los esquemas y pide a `schema\provisioner` su usuario, su rol, su servicio y su token; `schema\history_manager` guarda sus versiones; `automation\*` tiene una clase para cada recurso de Moodle; `schema\validation_store` guarda el resultado nocturno; `schema\additional_users_eraser` quita direcciones de una definición; `event\*` son lo que se escribe en el registro del sitio; `health\inspector` los comprueba y `notification\manager` envía el informe.
- **Persistencia**: cuatro tablas, `local_servicemanager_schemas`, `local_servicemanager_history` `local_servicemanager_logs` y `local_servicemanager_results`, una caché de sesión para los tokens nuevos, y los usuarios, los roles, los servicios externos y los tokens de Moodle.

Tres decisiones dan forma al diseño: cada esquema tiene recursos propios (DEC-001), la versión sube sola (DEC-005) y un esquema está activado o desactivado como lo está su servicio en Moodle (DEC-007). Sus razones están en el [registro de decisiones](../quality/decision-log.md).

## Clases de diseño

![Paquetes](./class-diagram.svg)

### Esquemas

![Clases de los esquemas](./class-diagram-schema.svg)

### Versiones

![Clases de las versiones](./class-diagram-versions.svg)

### Recursos de Moodle

![Clases de los recursos](./class-diagram-automation.svg)

### Estado

![Clases de las comprobaciones](./class-diagram-health.svg)

## Componentes

![Componentes](./components/components.svg)

## Modelo de datos

![Modelo de datos](./data-model/data-model.svg)

Los enlaces de un esquema a su usuario, su rol, su servicio y su token no son claves ajenas: alguien puede eliminar cualquiera de ellos en Moodle, y lo descubre un cambio del esquema o la comprobación diaria.

## Despliegue

![Despliegue](./deployment/deployment.svg)

## Realizaciones de casos de uso

| ID | Caso de uso | Secuencia |
| --- | --- | --- |
| UC-001 | [Crear un esquema](./use-cases/createSchema/README.md) | [secuencia](./use-cases/createSchema/sequence.svg) |
| UC-002 | [Cambiar un esquema](./use-cases/editSchema/README.md) | [secuencia](./use-cases/editSchema/sequence.svg) |
| UC-003 | [Revertir a una versión anterior](./use-cases/rollbackSchema/README.md) | [secuencia](./use-cases/rollbackSchema/sequence.svg) |
| UC-004 | [Comprobar el estado de los esquemas](./use-cases/checkHealth/README.md) | [secuencia](./use-cases/checkHealth/sequence.svg) |
| UC-005 | [Activar o desactivar los servicios web](./use-cases/changeWebServicesStatus/README.md) | [secuencia](./use-cases/changeWebServicesStatus/sequence.svg) |
| UC-006 | [Abrir el panel de esquemas](./use-cases/openSchemas/README.md) | [secuencia](./use-cases/openSchemas/sequence.svg) |
| UC-007 | [Abrir un esquema](./use-cases/openSchema/README.md) | [secuencia](./use-cases/openSchema/sequence.svg) |
| UC-008 | [Activar o desactivar un esquema](./use-cases/changeSchemaStatus/README.md) | [secuencia](./use-cases/changeSchemaStatus/sequence.svg) |
| UC-009 | [Eliminar un esquema](./use-cases/deleteSchema/README.md) | [secuencia](./use-cases/deleteSchema/sequence.svg) |
| UC-010 | [Importar esquemas](./use-cases/importSchemas/README.md) | [secuencia](./use-cases/importSchemas/sequence.svg) |
| UC-011 | [Exportar esquemas](./use-cases/exportSchemas/README.md) | [secuencia](./use-cases/exportSchemas/sequence.svg) |
| UC-012 | [Crear o sustituir un token](./use-cases/replaceToken/README.md) | [secuencia](./use-cases/replaceToken/sequence.svg) |
| UC-013 | [Abrir el historial de versiones](./use-cases/openVersions/README.md) | [secuencia](./use-cases/openVersions/sequence.svg) |
| UC-014 | [Abrir una versión anterior](./use-cases/openVersion/README.md) | [secuencia](./use-cases/openVersion/sequence.svg) |
| UC-015 | [Comparar dos versiones](./use-cases/compareVersions/README.md) | [secuencia](./use-cases/compareVersions/sequence.svg) |
| UC-016 | [Abrir las comprobaciones de un esquema](./use-cases/openHealthChecks/README.md) | [secuencia](./use-cases/openHealthChecks/sequence.svg) |
| UC-017 | [Seguir el estado de un servicio](./use-cases/followServiceState/README.md) | [secuencia](./use-cases/followServiceState/sequence.svg) |
| UC-018 | [Eliminar las comprobaciones antiguas](./use-cases/deleteOldChecks/README.md) | [secuencia](./use-cases/deleteOldChecks/sequence.svg) |
| UC-019 | [Eliminar las versiones antiguas](./use-cases/deleteOldVersions/README.md) | [secuencia](./use-cases/deleteOldVersions/sequence.svg) |
| UC-020 | [Validar los esquemas guardados](./use-cases/validateSchemas/README.md) | [secuencia](./use-cases/validateSchemas/sequence.svg) |
| UC-021 | [Consultar la referencia del YAML](./use-cases/openFormatReference/README.md) | [secuencia](./use-cases/openFormatReference/sequence.svg) |

## Configuración del proyecto

Véase [project-configuration.md](./project-configuration.md).
