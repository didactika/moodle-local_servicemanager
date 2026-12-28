---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actores

| Actor | Tipo | Objetivo | Casos de uso relacionados |
| --- | --- | --- | --- |
| Responsable | Primario | Describe el servicio de cada consumidor y lo mantiene al día. Tiene `local/servicemanager:manage`, que solo tienen los administradores del sitio hasta que se da a un rol, que también abre las páginas de [UC-006](./use-cases/openSchemas/README.md) y [UC-007](./use-cases/openSchema/README.md). | [UC-001](./use-cases/createSchema/README.md), [UC-002](./use-cases/editSchema/README.md), [UC-003](./use-cases/rollbackSchema/README.md), [UC-008](./use-cases/changeSchemaStatus/README.md), [UC-009](./use-cases/deleteSchema/README.md), [UC-010](./use-cases/importSchemas/README.md), [UC-011](./use-cases/exportSchemas/README.md), [UC-012](./use-cases/replaceToken/README.md), [UC-013](./use-cases/openVersions/README.md), [UC-014](./use-cases/openVersion/README.md), [UC-015](./use-cases/compareVersions/README.md) |
| Lector | Primario | Consulta los esquemas, su estado, sus comprobaciones y sus versiones, y los exporta. Tiene `local/servicemanager:view`, que los gestores tienen de forma predeterminada. | [UC-006](./use-cases/openSchemas/README.md), [UC-007](./use-cases/openSchema/README.md), [UC-011](./use-cases/exportSchemas/README.md), [UC-013](./use-cases/openVersions/README.md), [UC-014](./use-cases/openVersion/README.md), [UC-015](./use-cases/compareVersions/README.md), [UC-016](./use-cases/openHealthChecks/README.md), [UC-021](./use-cases/openFormatReference/README.md) |
| Administrador | Primario | Decide si los servicios web del sitio responden. Tiene `moodle/site:config`. | [UC-005](./use-cases/changeWebServicesStatus/README.md) |
| Integración | Sistema | Un script que mantiene los esquemas con los servicios web del plugin y un token propio; su cuenta necesita la capacidad de cada función. | [UC-001](./use-cases/createSchema/README.md), [UC-002](./use-cases/editSchema/README.md), [UC-006](./use-cases/openSchemas/README.md), [UC-007](./use-cases/openSchema/README.md), [UC-009](./use-cases/deleteSchema/README.md) |
| Sistema | Sistema | El propio Moodle: su planificador, a las horas de `db/tasks.php`, y el evento que anuncia un cambio de un servicio externo. | [UC-004](./use-cases/checkHealth/README.md), [UC-017](./use-cases/followServiceState/README.md), [UC-018](./use-cases/deleteOldChecks/README.md), [UC-019](./use-cases/deleteOldVersions/README.md), [UC-020](./use-cases/validateSchemas/README.md) |

Lo que permite cada capacidad está en [Permisos](page:reference/permissions).
