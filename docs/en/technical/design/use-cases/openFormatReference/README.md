---
id: UC-021
name: openFormatReference
title: Read the reference of the YAML
status: draft
origin: code
sourceOfTruth: code
---

# UC-021 Read the reference of the YAML — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openFormatReference/README.md) | [Analysis](../../../analysis/use-cases/openFormatReference/README.md) | **Design** | [Implementation](../../../implementation/use-cases/openFormatReference/README.md) | [Tests](../../../implementation/use-cases/openFormatReference/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/openFormatReference/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `pages/documentation.php` | page | `pages/documentation.php:30` |
| `documentation_page` | class | `classes/output/documentation_page.php:140` |
| `pages/download_example.php` | page | `pages/download_example.php:30` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `pages/documentation.php` | none | the reference | no capability |
| `pages/download_example.php` | none | a YAML file | no capability |

## Data touched

| Table or entity | Operation |
| --- | --- |
| none: the texts are strings of the plugin | read |
