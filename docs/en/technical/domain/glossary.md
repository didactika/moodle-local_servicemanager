---
id: GLO
status: draft
origin: code
sourceOfTruth: code
---

# Glossary

One term for each meaning, in the interface, in the model and in these pages.

| Term | Meaning | Avoid |
| --- | --- | --- |
| Schema | The YAML description of one consumer: its functions, extra capabilities, additional users and role, with the ID and the name that identify it. | template |
| Consumer | The external system that calls Moodle with the token of a schema. | client |
| Service user | The user of Moodle with which the consumer calls. | technical user |
| External service | The external service of Moodle with the functions the consumer may call and the users authorised on it. | function list |
| Resources | The user, the role, the external service and the token that a schema creates. | objects |
| Critical function | A function without which the consumer cannot work. The form calls it a required function. | main function |
| Optional function | A function that the consumer can do without. | secondary function |
| Additional user | The address of a person of the site who may also use the service. | guest |
| Definition | What makes a schema act: functions, capabilities, users, plugins, role and file access. The name, the maintainer and the description are not part of it. | content |
| Enabled schema | A schema whose external service is enabled in Moodle; its service user is not suspended. | active schema |
| Status | What the last check found: healthy, warning or critical. | health level |
| Version | The YAML of a schema at one moment, with its number, author and reason. | revision |
| Backup | The version that a rollback keeps of the state it leaves. | restore point |
