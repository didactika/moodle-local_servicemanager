---
id: PRF
status: draft
origin: code
sourceOfTruth: code
---

# Perfil del proyecto

| Elemento | Valor |
| --- | --- |
| Proyecto | `local_servicemanager` |
| Idioma de la documentación | Inglés y español |
| Sentido | código -> documentación |
| Versión | 1.2.2 (`version.php:33`) |

## Objetivo del proyecto

Dar a cada sistema externo un servicio web solo con los permisos que necesita, a partir de una descripción que se conserva, se comprueba y se puede revertir.

## Alcance

Dentro del alcance: lo que indica la [visión](../requirements/vision.md), en Moodle 4.0 a 5.2. La documentación cubre el código de esta rama y sus pruebas automáticas.

## Supuestos

| ID | Supuesto | Debe confirmarlo |
| --- | --- | --- |
| S-001 | Las prioridades del catálogo, leídas del código y del registro de cambios (Q-004). | El responsable del producto |
| S-002 | La exposición de los riesgos, estimada a partir del código. | El responsable del producto |
