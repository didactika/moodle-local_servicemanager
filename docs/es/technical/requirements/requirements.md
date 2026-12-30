---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Catálogo de requisitos

## Funcionales

| ID | Requisito | Prioridad | Origen | Confirmado por | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| RF-001 | Un responsable crea un servicio a partir de un esquema, escrito en un formulario guiado o en YAML: su usuario, su rol, su servicio externo y, si se pide, su token. | Debe | `classes/schema/manager.php:76` | Responsable del producto | UC-001 |
| RF-002 | Un responsable cambia un esquema, y lo que creó se ajusta a él; se conserva cada versión. | Debe | `classes/schema/manager.php:88`, `classes/schema/provisioner.php:140` | Responsable del producto | UC-002 |
| RF-003 | Un responsable devuelve un esquema a una versión anterior. | Debería | `classes/schema/history_manager.php:148` | Responsable del producto | UC-003 |
| RF-004 | El plugin comprueba cada día que lo que creó cada esquema activado sigue ahí y funciona, guarda el resultado e informa. | Debe | `classes/task/health_check.php:48`, `pages/health.php:35` | Responsable del producto | UC-004, UC-016 |
| RF-005 | Los esquemas se activan, se desactivan, se eliminan, se importan y se exportan, uno o varios a la vez. | Debe | `classes/external/set_enabled.php:57`, `classes/schema/importer.php:76`, `pages/bulk_action.php:29` | Responsable del producto | UC-008, UC-009, UC-010, UC-011 |
| RF-006 | Un responsable recorre las versiones de un esquema, abre una y compara dos, por lo que cambió y línea a línea. | Debería | `classes/schema/version_summary.php:40`, `classes/schema/line_diff.php:42` | Responsable del producto | UC-013, UC-014, UC-015 |
| RF-007 | Un script lee, crea, cambia y elimina esquemas con los servicios web del plugin. | Podría | `db/services.php:119` | Responsable del producto | UC-001, UC-002, UC-006, UC-007, UC-009 |
| RF-008 | Un administrador activa o desactiva desde el panel los servicios web del sitio y cada protocolo. | Debería | `classes/external/set_web_services.php:67` | Responsable del producto | UC-005 |
| RF-009 | Los esquemas se enumeran, se buscan y se filtran, y cada uno tiene una página con lo que dice y lo que creó. | Debe | `classes/output/dashboard_page.php:33`, `classes/output/schema_page.php:73` | Responsable del producto | UC-006, UC-007 |
| RF-010 | Un responsable crea o sustituye el token de un esquema. Un sitio puede fijar cuánto duran los tokens nuevos. | Debe | `classes/external/regenerate_token.php:56` | Responsable del producto | UC-012 |
| RF-011 | Un esquema sigue el estado que se da a su servicio en la administración de Moodle. | Debería | `classes/observer.php:35` | Responsable del producto | UC-017 |
| RF-012 | Las comprobaciones y las versiones antiguas se eliminan solas. | Debería | `classes/task/cleanup_logs.php:41`, `classes/task/version_cleanup_task.php:41` | Responsable del producto | UC-018, UC-019 |
| RF-013 | Los esquemas guardados se validan cada noche con lo que tiene el sitio; el resultado se guarda, se muestra en las páginas y se envía cuando un esquema falla de una forma nueva. | Podría | `classes/task/scheduled_validation_task.php:41` | Responsable del producto | UC-020 |
| RF-014 | La referencia del YAML está en el plugin, con un ejemplo para descargar. | Podría | `classes/output/documentation_page.php:27`, `pages/download_example.php:32` | Responsable del producto | UC-021 |

## No funcionales

| ID | Atributo de calidad | Requisito | Medida | Prioridad |
| --- | --- | --- | --- | --- |
| RNF-001 | Seguridad | Cada consumidor solo llega a lo que dice su esquema, con un usuario, un rol y un servicio propios. | 1 usuario, 1 rol y 1 servicio por esquema (`classes/schema/provisioner.php:81`). | Debe |
| RNF-002 | Integridad | Crear un servicio es todo o nada (RN-003). | 0 recursos tras un fallo (`classes/schema/provisioner.php:222`); lo cubren 0 pruebas automáticas. | Debe |
| RNF-003 | Seguridad | Leer y cambiar esquemas necesita capacidades propias; la de cambiarlos no pertenece a ningún rol de forma predeterminada. | 11 de las 11 funciones de servicio web comprueban una capacidad. | Debe |
| RNF-004 | Privacidad | El plugin declara, exporta y elimina los datos personales que conserva, incluida la dirección de una persona en las definiciones y en todas las versiones (RN-024). | 3 tablas declaradas (`classes/privacy/provider.php:60`); 7 pruebas automáticas cubren el proveedor (`tests/privacy_provider_test.php`). | Debe |
| RNF-005 | Compatibilidad | El plugin funciona en Moodle 4.0 a 5.2, con PostgreSQL y MariaDB. | 20 trabajos de pruebas automáticas pasan en Moodle 4.0, 4.1, 4.5 y 5.2, con PHP 7.4 a 8.4. | Debe |
| RNF-006 | Localización | Todos los textos de la interfaz están traducidos al inglés, español, portugués, italiano y francés. | 5 idiomas con 520 textos cada uno. | Debería |

## Reglas de negocio

Las reglas están en el [modelo de dominio](../domain/README.md); cada caso de uso repite las que aplica.
