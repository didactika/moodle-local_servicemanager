---
id: UC-005
name: changeWebServicesStatus
title: Activar o desactivar los servicios web
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Activar o desactivar los servicios web — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeWebServicesStatus/README.md) | [Análisis](../../../analysis/use-cases/changeWebServicesStatus/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/changeWebServicesStatus/README.md) | [Pruebas](../../../implementation/use-cases/changeWebServicesStatus/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/changeWebServicesStatus/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `set_web_services::execute` | servicio web | `classes/external/set_web_services.php:62` |
| `pages/web_services.php` | página | `pages/web_services.php:33` |
| `web_services::apply` | método | `classes/local/web_services.php:38` |
| `ws_status::describe` | método | `classes/output/ws_status.php:44` |
| `Summary` | componente React | `js/esm/src/components/dashboard/Summary.tsx:36` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `local_servicemanager_set_web_services` | `enable`, `protocol` | `message`, `enabled`, `level`, `protocols`, `canConfigure` y los enlaces | `invalidparameter`; falta la capacidad |
| `pages/web_services.php` | `enable`, `protocol`, `returnurl`, `sesskey` | el panel, con un mensaje; es la vía sin scripts | falta la capacidad |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `config` (`enablewebservices`, `webserviceprotocols`) | actualización |
| `config_log` | creación |
