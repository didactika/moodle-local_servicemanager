---
id: UC-010
name: importSchemas
title: Importar esquemas
status: draft
origin: code
sourceOfTruth: code
---

# UC-010 Importar esquemas — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/importSchemas/README.md) | [Análisis](../../../analysis/use-cases/importSchemas/README.md) | [Diseño](../../../design/use-cases/importSchemas/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/importSchemas/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/importSchemas/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/import.php` | página | `pages/import.php:106` | sí |
| `import_schema_form` | formulario | `classes/form/import_schema_form.php:35` | sí |
| `importer::import_single` | método | `classes/schema/importer.php:76` | sí |
| `importer::resolve_conflict` | método | `classes/schema/importer.php:165` | sí |
| `importer::with_free_name` | método | `classes/schema/importer.php:206` | sí |
| `import_result_page` | clase | `classes/output/import_result_page.php:31` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Se importa un fichero YAML válido | flujo principal | `tests/behat/import.feature:12` | pasa |
| Importar sin fichero lo pide | A1 | `tests/behat/import.feature:21` | pasa |
| Renombrar toma un nombre libre | A4, RN-016 | `tests/manager_test.php:238` | pasa |
| Renombrar conserva un nombre libre | A4, RN-016 | `tests/manager_test.php:257` | pasa |
| Renombrar reescribe un nombre entre comillas | A4, RN-016 | `tests/manager_test.php:273` | pasa |
| Sin prueba automática | A2, A3, A5 |  | sin ejecutar |
