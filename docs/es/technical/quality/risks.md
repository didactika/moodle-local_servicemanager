---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Riesgos

Exposición: alta, media o baja. Arquitectura: sí cuando el riesgo puede cambiar la estructura del plugin.

| ID | Riesgo | Exposición | Arquitectura | Mitigación | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| R-001 | Un esquema da a un consumidor más de lo debido: un rol con cualquier capacidad y un token. | alta | no | Solo los administradores del sitio cambian esquemas de forma predeterminada (DEC-008); la página de un esquema enumera cada capacidad con su función. | createSchema, editSchema, importSchemas |
| R-002 | Un token se filtra o no se sustituye nunca. | alta | no | Se muestra una vez y uno nuevo lo invalida (RN-013). Caduca solo cuando el sitio fija una duración, y la comprobación avisa 14 días antes (RN-022). | createSchema, replaceToken |
| R-003 | Moodle cambia el funcionamiento de los servicios externos, los roles o los tokens. | media | sí | Cada uno está en una clase propia de `classes/automation`; las comprobaciones automáticas se ejecutan en cada Moodle de la rama que enumera el requisito RNF-005. | createSchema, editSchema, checkHealth |
| R-004 | Las líneas para Moodle 4.0 a 5.2 y para Moodle 5.3 dejan de comportarse igual. | media | sí | Comparten las clases de los esquemas, los servicios web, los textos y los escenarios que se prueban en el navegador. | openSchemas, openSchema, compareVersions |
| R-005 | Un fichero exportado, o una cuenta que solo lee, saca datos personales del sitio. | media | no | Los ficheros no llevan tokens; sí llevan las direcciones de los usuarios adicionales, que se quitan al pedir eliminar los datos de una persona (RN-024). | exportSchemas, openSchema |
| R-006 | Nadie lee que un servicio se ha roto. | media | no | Un informe diario por correo, de forma predeterminada a los administradores. | checkHealth, validateSchemas |
