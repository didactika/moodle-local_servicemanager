---
id: UC-010
name: importSchemas
title: Importar esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Importar esquemas — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/importSchemas/README.md) | [Análisis](../../../analysis/use-cases/importSchemas/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/importSchemas/README.md) | [Pruebas](../../../implementation/use-cases/importSchemas/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/importSchemas/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `pages/import.php` | página | `pages/import.php:106` |
| `import_schema_form` | formulario | `classes/form/import_schema_form.php:35` |
| `importer::import_single` | método | `classes/schema/importer.php:76` |
| `importer::resolve_conflict` | método | `classes/schema/importer.php:165` |
| `importer::with_free_name` | método | `classes/schema/importer.php:206` |
| `import_result_page` | clase | `classes/output/import_result_page.php:31` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/import.php` | `importfile`, `conflict_action`: `skip`, `overwrite` o `rename` | el resultado de cada esquema: importado, actualizado, omitido o fallido | `import_error_invalid_yaml`, `import_error_no_id`, `import_error_zip`, `import_error_zip_empty` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_servicemanager_schemas`, `local_servicemanager_history` | creación y actualización |
| ficheros de borrador de la persona | lectura |
