---
id: UC-005
name: changeWebServicesStatus
title: Activar o desactivar los servicios web
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Activar o desactivar los servicios web — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeWebServicesStatus/README.md) | **Análisis** | [Diseño](../../../design/use-cases/changeWebServicesStatus/README.md) | [Implementación](../../../implementation/use-cases/changeWebServicesStatus/README.md) | [Pruebas](../../../implementation/use-cases/changeWebServicesStatus/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/changeWebServicesStatus/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ChangeWebServicesStatusView | frontera | La franja de los servicios web en el panel. |
| WebServiceStateController | control | Lee y cambia el estado de los servicios web del sitio. |
| WebServiceState | entidad | Si los servicios web del sitio están activados y qué protocolos responden. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista pregunta antes de llamar a `changeState`. |
| A2 | `WebServiceStateController` lo rechaza; la vista lo indica. |
| A3 | La vista no ofrece botones. |

## Colaboración

![Colaboración](./collaboration.svg)
