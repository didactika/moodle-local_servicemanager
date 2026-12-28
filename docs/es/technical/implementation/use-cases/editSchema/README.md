---
id: UC-002
name: editSchema
title: Cambiar un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Cambiar un esquema — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/editSchema/README.md) | [Análisis](../../../analysis/use-cases/editSchema/README.md) | [Diseño](../../../design/use-cases/editSchema/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/editSchema/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/editSchema/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/create.php` | página | `pages/create.php:115` | sí |
| `pages/edit.php` | página | `pages/edit.php:33` | sí |
| `guided_schema_form::values_from_yaml` | formulario | `classes/form/guided_schema_form.php:287` | sí |
| `update_schema::execute` | servicio web | `classes/external/update_schema.php:54` | sí |
| `manager::says_the_same` | método | `classes/schema/manager.php:402` | sí |
| `manager::apply_update` | método | `classes/schema/manager.php:310` | sí |
| `version_resolver::resolve` | método | `classes/schema/version_resolver.php:94` | sí |
| `provisioner::reconcile` | método | `classes/schema/provisioner.php:137` | sí |
| `provisioner::deauthorize_removed_users` | método | `classes/schema/provisioner.php:174` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un cambio de la definición se guarda con su versión | flujo principal | `tests/manager_update_test.php:55` | pasa |
| Se guardan cambios desde el formulario guiado | flujo principal | `tests/behat/edit.feature:23` | pasa |
| Se guardan cambios desde el editor YAML | flujo principal | `tests/behat/edit.feature:32` | pasa |
| Un usuario adicional quitado pierde la autorización | RN-012 | `tests/manager_update_test.php:501` | pasa |
| El usuario del servicio la conserva cuando se quita su dirección | RN-012 | `tests/manager_update_test.php:524` | pasa |
| El motivo de una versión nombra el esquema | flujo principal | `tests/manager_update_test.php:564` | pasa |
| El ID de un esquema no se puede cambiar | A1, RN-005 | `tests/behat/edit.feature:71` | pasa |
| Guardar el formulario sin tocarlo no es un cambio | A2 | `tests/guided_schema_form_test.php:121` | pasa |
| Un cambio que mantiene la versión toma la siguiente | A3, RN-004 | `tests/manager_update_test.php:115` | pasa |
| Cambiar solo los metadatos mantiene la versión | A4, RN-004 | `tests/manager_update_test.php:145` | pasa |
| Un rol y un servicio que ya no existen se crean de nuevo, con el token | A5 | `tests/manager_update_test.php:206` | pasa |
| Un usuario eliminado se crea de nuevo | A5 | `tests/manager_update_test.php:259` | pasa |
| Cancelar no cambia nada | A6 | `tests/behat/edit.feature:89` | pasa |
