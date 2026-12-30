---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Risks

Exposure: high, medium or low. Architecture: yes when the risk can change the structure of the plugin.

| ID | Risk | Exposure | Architecture | Mitigation | Use cases |
| --- | --- | --- | --- | --- | --- |
| R-001 | A schema gives a consumer more than it should: a role with any capability and a token. | high | no | Only site administrators change schemas by default (DEC-008); the page of a schema lists every capability with its function. | createSchema, editSchema, importSchemas |
| R-002 | A token leaks or is never replaced. | high | no | It is shown once and a new one invalidates it (RN-013). It expires only when the site sets a lifetime, and the health check warns 14 days before (RN-022). | createSchema, replaceToken |
| R-003 | Moodle changes how external services, roles or tokens work. | medium | yes | Each one is in a class of its own in `classes/automation`; the automatic checks run on every Moodle of the branch that is listed in the requirement RNF-005. | createSchema, editSchema, checkHealth |
| R-004 | The lines for Moodle 4.0 to 5.2 and for Moodle 5.3 stop behaving the same. | medium | yes | They share the classes of the schemas, the web services, the texts and the scenarios tested in the browser. | openSchemas, openSchema, compareVersions |
| R-005 | An exported file, or an account that only reads, carries personal data out of the site. | medium | no | The files have no tokens; they do have the addresses of the additional users, which a request to delete the data of a person takes out (RN-024). | exportSchemas, openSchema |
| R-006 | Nobody reads that a service broke. | medium | no | A daily report by mail, by default to the administrators. | checkHealth, validateSchemas |
