# Preguntas abiertas

Lo que no responden el código, el registro de cambios ni el historial.

| ID | Pregunta | Bloquea | Preguntada | Respuesta |
| --- | --- | --- | --- | --- |
| Q-001 | ¿Cómo se mide el éxito del plugin? | Objetivos de la visión | No |  |
| Q-002 | ¿Cuántos esquemas debe soportar un sitio? El panel dibuja como máximo 1000 (`classes/output/dashboard_page.php:37`). | RF-009 | No |  |
| Q-003 | ¿Qué nivel de accesibilidad se debe alcanzar y quién lo comprueba? | Catálogo de requisitos | No |  |
| Q-004 | ¿Quién confirma la prioridad de los requisitos? | Catálogo de requisitos | No |  |
| Q-005 | Las direcciones de los usuarios adicionales están en el YAML de un esquema y de sus versiones, quien tiene `local/servicemanager:view` puede exportarlas, y el plugin las declara y exporta como datos personales pero no las elimina. ¿Es aceptable? | RNF-004, UC-011 | No |  |
| Q-006 | ¿Deben la creación, el cambio y la eliminación de un esquema, y la creación de un token, dejar registro en el registro de Moodle? El plugin no tiene eventos propios. | UC-001, UC-002, UC-009, UC-012 | No |  |
| Q-007 | ¿Debe caducar un token? Hoy dura hasta que se sustituye o se elimina. | UC-012, R-002 | No |  |
| Q-008 | ¿Quién lee el resultado de la validación nocturna? Solo está en el registro de la tarea. | UC-020 | No |  |
| Q-010 | ¿Deben una versión anterior y la comparación de dos necesitar la capacidad del historial? El historial necesita `local/servicemanager:manage`; ellas se abren con `local/servicemanager:view`. | UC-014, UC-015 | Sí | No. El historial, una versión anterior y la comparación se abren con `local/servicemanager:view` o `local/servicemanager:manage`; revertir necesita `local/servicemanager:manage`. |
