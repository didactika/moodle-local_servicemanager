---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Modelo de dominio

## Propósito

Un sitio Moodle da servicios web a los sistemas que lo rodean. A mano, cada uno es un usuario, un rol, una lista de capacidades, un servicio externo y un token. Web Service Manager nombra ese conjunto como un esquema, crea sus partes y las mantiene iguales a lo que dice el esquema. Este modelo nombra los conceptos que hay detrás; las palabras están en el [glosario](./glossary.md).

## Jerarquía de entidades

La posición vertical de una entidad expresa su importancia para el objetivo del proyecto. No es herencia ni composición UML.

| Nivel | Significado | Entidades | Por qué están aquí |
| --- | --- | --- | --- |
| 1 | Núcleo: el proyecto no puede existir sin ellas | Schema | El plugin existe para convertir una descripción en un servicio y mantener los dos iguales. |
| 2 | Estructurales: dependen directamente del núcleo | SchemaVersion, ServiceUser, ServiceRole, ExternalService, Token | Lo que crea un esquema en Moodle, y las versiones que ha tenido. |
| 3 | Detalle: califican o especializan el nivel 2 | WebServiceFunction, Capability, RoleSettings, AdditionalUser, HealthLog | Dicen qué ofrece el servicio, qué puede hacer su rol, quién más lo usa y cómo ha estado. |
| 4 | Soporte: catálogos, auditoría, configuración | SiteSettings, WebServiceState, ExchangeFile | Fijan qué conserva el sitio y si responde, y llevan esquemas entre sitios. |

## Diagramas

![Modelo de dominio](./domain-model.svg)

![Modelo de dominio simplificado](./domain-model-simple.svg)

## Diccionario de entidades

| Entidad | Nivel | Definición | Atributos clave | Atributos omitidos y motivo |
| --- | --- | --- | --- | --- |
| Schema | 1 | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. | `schema_id`, `name`, `version`, `enabled`, `status` | Descripción, responsable, hash, fechas y enlaces a lo que creó: en el [modelo de datos](../design/data-model/data-model.svg). |
| SchemaVersion | 2 | El YAML de un esquema como era en un momento, con quién lo guardó y por qué. | `version`, `change_reason`, `changedby`, `timecreated` | Hash: solo para comparar. |
| ServiceUser | 2 | El usuario de Moodle con el que llama el consumidor. | `username` (`ws.{id}`), `suspended` | El resto pertenece a la tabla `user` de Moodle. |
| ServiceRole | 2 | El rol de ese usuario, solo con las capacidades que necesitan sus funciones y las adicionales. | `shortname` (`ws_{id}`) | El resto pertenece a la tabla `role` de Moodle. |
| ExternalService | 2 | El servicio externo de Moodle con las funciones a las que puede llamar el consumidor y los usuarios autorizados en él. | `shortname` (`ws_{id}`), `enabled`, `downloadfiles`, `uploadfiles` | El resto pertenece a la tabla `external_services` de Moodle. |
| Token | 2 | El secreto que el consumidor envía con cada llamada. | `token`, `lastaccess` | El resto pertenece a la tabla `external_tokens` de Moodle. |
| WebServiceFunction | 3 | Una función de los servicios web de Moodle que enumera un esquema: crítica cuando el consumidor no puede trabajar sin ella. | `name`, `critical` | Ninguno. |
| Capability | 3 | Una capacidad que se da al rol: una que declara una función, o una adicional. | `name` | Ninguno. |
| RoleSettings | 3 | Lo que dice la sección `role`: dónde se asigna el rol, qué impide y qué prohíbe, y los roles que puede asignar, modificar, tomar y ver. | `context_levels`, `prevent`, `prohibit`, `allow_assign`, `allow_override`, `allow_switch`, `allow_view` | Ninguno. |
| AdditionalUser | 3 | La dirección de una persona del sitio que también puede usar el servicio. | `email` | Ninguno. |
| HealthLog | 3 | El resultado de una comprobación de un esquema. | `status`, `message`, `details`, `timecreated` | Ninguno. |
| SiteSettings | 4 | Los ajustes del plugin: a quién se avisa, si se comprueban los esquemas, y cuánto se conservan las comprobaciones y las versiones. | `notification_level`, `healthcheck_enabled`, `cleanup_retention_days`, `version_retention_max` | Los otros cuatro: en la [configuración del proyecto](../design/project-configuration.md). |
| WebServiceState | 4 | Si los servicios web del sitio están activados y qué protocolos responden. | `enablewebservices`, `webserviceprotocols` | Son ajustes de Moodle, no una tabla del plugin. |
| ExchangeFile | 4 | El fichero YAML, o el ZIP con varios, que lleva esquemas entre sitios. | `schemas` | El `manifest.json` del ZIP: la importación no lo lee. |

## Reglas de negocio

| ID | Regla | Entidades | Fuente |
| --- | --- | --- | --- |
| RN-001 | El ID y el nombre de un esquema son únicos, porque de ellos salen los nombres de su usuario, su rol y su servicio. | Schema | `classes/schema/validator.php:88` |
| RN-002 | Una función crítica que el sitio no tiene, una función repetida y un rol que no existe son errores: el esquema no se guarda. Una función opcional, un plugin, una capacidad o un usuario adicional que no se encuentra solo avisa. | WebServiceFunction, Capability, RoleSettings, AdditionalUser | `classes/schema/validator.php:136`, `classes/schema/validator.php:173` |
| RN-003 | Todo lo que crea un esquema nuevo se elimina cuando falla alguna parte. | ServiceUser, ServiceRole, ExternalService, Token | `classes/schema/provisioner.php:81`, `classes/schema/provisioner.php:222` |
| RN-004 | Un cambio de la definición es una versión nueva: la escrita cuando nunca se usó y no es inferior a la última; si no, la última con su último número aumentado en uno. Un cambio solo del nombre, el responsable o la descripción mantiene la versión. Un esquema sin versión empieza en la 1.0.0. | SchemaVersion | `classes/schema/version_resolver.php:94`, `classes/schema/version_resolver.php:53` |
| RN-005 | El ID de un esquema no cambia nunca. | Schema | `classes/schema/manager.php:347` |
| RN-006 | Una reversión conserva primero el estado que deja, salvo que ese estado sea la versión más reciente del historial. | SchemaVersion | `classes/schema/history_manager.php:148` |
| RN-007 | Solo una reversión lleva un esquema a una versión inferior. | Schema, SchemaVersion | `classes/schema/version_policy.php:53`, `classes/schema/version_policy.php:41` |
| RN-008 | Un esquema toma el peor estado de sus funciones, su usuario, su servicio y su token: correcto, advertencia o crítico. | Schema, HealthLog | `classes/health/inspector.php:129` |
| RN-009 | Desactivar un esquema desactiva su servicio y suspende su usuario; no se elimina nada, y el esquema no se comprueba mientras está desactivado. | Schema, ServiceUser, ExternalService | `classes/schema/provisioner.php:242`, `classes/task/health_check.php:48` |
| RN-010 | Los servicios web del sitio y sus protocolos solo los cambia quien tiene `moodle/site:config`, y cada cambio queda en el registro de la configuración de Moodle. | WebServiceState | `classes/external/set_web_services.php:62`, `classes/local/web_services.php:38` |
| RN-011 | Una búsqueda encuentra los esquemas que tienen todas las palabras en su nombre, su ID o su versión. Los estados, la activación y el periodo del último cambio la reducen más. | Schema | `js/esm/src/lib/listing.ts:125` |
| RN-012 | Los usuarios adicionales están autorizados en el servicio. Quien se quita de la lista pierde la autorización, también con una importación o una reversión; quien se autorizó a mano en Moodle la conserva, y el usuario del servicio también. | AdditionalUser, ExternalService | `classes/schema/provisioner.php:179`, `classes/automation/service_manager.php:168` |
| RN-013 | Un token se muestra una vez, a quien lo creó. Un token nuevo invalida el anterior al momento. Una importación nunca crea ninguno. | Token | `classes/automation/token_manager.php:73`, `classes/cache_provider.php:35` |
| RN-014 | Un esquema está activado o desactivado como lo está su servicio en Moodle. | Schema, ExternalService | `classes/schema/manager.php:245`, `classes/schema/manager.php:258` |
| RN-015 | Con el nivel **Crítico** el informe solo se envía cuando un esquema es crítico, con todo lo encontrado; con **Advertencia**, cuando hay algo que decir; con **Todos**, siempre. | HealthLog, SiteSettings | `classes/task/health_check.php:114` |
| RN-016 | **Renombrar** añade `.imported` al ID, después `.imported1`, `.imported2`, hasta que queda libre. El nombre recibe `(imported)`, después `(imported 2)`, solo cuando está en uso. | ExchangeFile, Schema | `classes/schema/importer.php:272`, `classes/schema/importer.php:206` |
| RN-017 | Las comprobaciones se conservan 30 días y cada esquema conserva sus 10 versiones más recientes, salvo que los ajustes indiquen otra cosa o desactiven la limpieza. | HealthLog, SchemaVersion, SiteSettings | `classes/task/cleanup_logs.php:41`, `classes/task/version_cleanup_task.php:41` |
| RN-018 | El rol tiene las capacidades que declaran sus funciones, las adicionales, y `webservice/rest:use` y `webservice/soap:use`. | ServiceRole, Capability | `classes/schema/provisioner.php:420` |
| RN-019 | Un ID solo tiene letras, dígitos y puntos, y como máximo 50 caracteres. | Schema | `classes/schema/yaml_parser.php:92` |
| RN-020 | El usuario de un esquema es `ws.{id}`; su rol y su servicio son `ws_{id}`, con los puntos cambiados por guiones bajos. | ServiceUser, ServiceRole, ExternalService | `classes/automation/user_manager.php:41`, `classes/schema/yaml_parser.php:102` |
| RN-021 | Lo que se hace con un esquema y con su token se escribe en el registro del sitio, una vez por cada cambio real, con quién lo hizo, el ID del esquema y su versión; nunca un token ni una dirección. | Schema, Token | `classes/event/schema_event.php:29`, `classes/schema/manager.php:126` |
| RN-022 | Un token caduca solo cuando el sitio fija una duración, que se aplica a los que se crean desde entonces. La comprobación avisa en sus últimos 14 días y es crítica una vez caducado. | Token, SiteSettings | `classes/automation/token_manager.php:39`, `classes/health/inspector.php:309` |
| RN-023 | La validación nocturna guarda el último resultado de cada esquema y envía un aviso cuando sus errores son nuevos o distintos, no mientras sigan igual. Guardar o eliminar el esquema borra el resultado. | Schema | `classes/schema/validation_store.php:39`, `classes/task/scheduled_validation_task.php:41` |
| RN-024 | Una solicitud de eliminar los datos de una persona quita su dirección de las definiciones y de todas las versiones, sin cambiar lo demás, y le retira la autorización en los servicios. Una definición que no se puede leer no se reescribe. | AdditionalUser, SchemaVersion | `classes/privacy/provider.php:317`, `classes/schema/additional_users_eraser.php:53` |

## Ciclos de vida

![Ciclo de vida de un esquema](./entity-states/entity-states.svg)
