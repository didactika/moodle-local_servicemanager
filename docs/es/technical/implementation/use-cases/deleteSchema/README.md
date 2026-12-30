---
id: UC-009
name: deleteSchema
title: Eliminar un esquema
status: draft
origin: code
sourceOfTruth: code
---

# UC-009 Eliminar un esquema — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteSchema/README.md) | [Análisis](../../../analysis/use-cases/deleteSchema/README.md) | [Diseño](../../../design/use-cases/deleteSchema/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/deleteSchema/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/deleteSchema/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `pages/delete.php` | página | `pages/delete.php:56` | sí |
| `pages/bulk_action.php` | página | `pages/bulk_action.php:74` | sí |
| `delete_schema::execute` | servicio web | `classes/external/delete_schema.php:52` | sí |
| `manager::delete_schema` | método | `classes/schema/manager.php:112` | sí |
| `provisioner::deprovision` | método | `classes/schema/provisioner.php:204` | sí |
| `xmldb_local_servicemanager_uninstall` | función | `db/uninstall.php:24` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Un esquema se elimina con lo que creó | flujo principal | `tests/manager_test.php:158` | pasa |
| Se elimina el rol | flujo principal | `tests/role_manager_test.php:166` | pasa |
| Se elimina el usuario | flujo principal | `tests/user_manager_test.php:118` | pasa |
| Se elimina el servicio | flujo principal | `tests/service_manager_test.php:131` | pasa |
| Eliminar los esquemas elegidos pregunta antes | A1, A2 | `tests/behat/dashboard.feature:95` | pasa |
| Se rechaza eliminar un esquema que no existe | A3 | `tests/external_crud_test.php:88` | pasa |
| Cada cambio real se registra una vez | RN-021 | `tests/events_test.php:69` | pasa |
