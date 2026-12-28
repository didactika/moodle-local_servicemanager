---
id: GLO
status: draft
origin: code
sourceOfTruth: code
---

# Glosario

Un término para cada significado, en la interfaz, en el modelo y en estas páginas.

| Término | Significado | Evitar |
| --- | --- | --- |
| Esquema | La descripción YAML de un consumidor: sus funciones, capacidades adicionales, usuarios adicionales y rol, con el ID y el nombre que lo identifican. | plantilla |
| Consumidor | El sistema externo que llama a Moodle con el token de un esquema. | cliente |
| Usuario del servicio | El usuario de Moodle con el que llama el consumidor. | usuario técnico |
| Servicio externo | El servicio externo de Moodle con las funciones a las que puede llamar el consumidor y los usuarios autorizados en él. | lista de funciones |
| Recursos | El usuario, el rol, el servicio externo y el token que crea un esquema. | objetos |
| Función crítica | Una función sin la que el consumidor no puede trabajar. El formulario la llama función obligatoria. | función principal |
| Función opcional | Una función de la que el consumidor puede prescindir. | función secundaria |
| Usuario adicional | La dirección de una persona del sitio que también puede usar el servicio. | invitado |
| Definición | Lo que hace actuar a un esquema: funciones, capacidades, usuarios, plugins, rol y acceso a ficheros. El nombre, el responsable y la descripción no forman parte de ella. | contenido |
| Esquema activado | Un esquema cuyo servicio externo está activado en Moodle; su usuario del servicio no está suspendido. | esquema activo |
| Estado | Lo que encontró la última comprobación: correcto, advertencia o crítico. | nivel de salud |
| Versión | El YAML de un esquema en un momento, con su número, su autor y su motivo. | revisión |
| Copia de seguridad | La versión que una reversión conserva del estado que deja. | punto de restauración |
