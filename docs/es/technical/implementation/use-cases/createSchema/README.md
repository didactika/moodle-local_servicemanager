---
id: UC-001
name: createSchema
title: Crear un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Crear un esquema — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createSchema/README.md) | [Análisis](../../../analysis/use-cases/createSchema/README.md) | [Diseño](../../../design/use-cases/createSchema/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/createSchema/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/createSchema/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/create.php` | página | `pages/create.php:38` | sí |
| `guided_schema_form::validation` | formulario | `classes/form/guided_schema_form.php:377` | sí |
| `create_schema_form::validation` | formulario | `classes/form/create_schema_form.php:67` | sí |
| `create_schema::execute` | servicio web | `classes/external/create_schema.php:58` | sí |
| `get_suggestions::execute` | servicio web | `classes/external/get_suggestions.php:54` | sí |
| `manager::store_new_schema` | método | `classes/schema/manager.php:265` | sí |
| `validator::validate` | método | `classes/schema/validator.php:53` | sí |
| `provisioner::provision` | método | `classes/schema/provisioner.php:81` | sí |
| `history_manager::save_version` | método | `classes/schema/history_manager.php:40` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un esquema crea su usuario, su rol, su servicio y su token | flujo principal | `tests/manager_test.php:54` | pasa |
| Crear un esquema anuncia los eventos de Moodle | flujo principal | `tests/manager_test.php:76` | pasa |
| Se crea un esquema sin token | flujo principal | `tests/manager_test.php:104` | pasa |
| El formulario guiado crea un esquema | flujo principal | `tests/behat/create.feature:13` | pasa |
| Las funciones se sugieren al escribir | flujo principal | `tests/behat/create.feature:93` | pasa |
| El servicio web responde con los textos del plugin | flujo principal | `tests/external_crud_test.php:66` | pasa |
| Un esquema nuevo empieza en la primera versión | RN-004 | `tests/version_resolver_test.php:119` | pasa |
| El formulario guiado pasa lo rellenado al editor YAML | A1 | `tests/behat/create.feature:41` | pasa |
| Se crea un esquema escribiendo su YAML | A1 | `tests/behat/create.feature:69` | pasa |
| El formulario indica que el ID está en uso | A2, RN-001 | `tests/behat/create.feature:32` | pasa |
| Se rechaza un YAML que no es un esquema | A2 | `tests/behat/create.feature:86` | pasa |
| Un rol que no existe es un error; una capacidad desconocida solo avisa | A2, A4 | `tests/role_settings_test.php:94` | pasa |
| Sin prueba automática | A3, A5 |  | sin ejecutar |
