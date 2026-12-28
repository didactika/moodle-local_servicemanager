---
title: Versions and comparison
summary: The history, the comparison of two versions and the way back.
order: 30
---

The plugin keeps a version each time the definition of a schema changes. **Version History**, from the dashboard or the page of the schema, lists them. It needs `local/servicemanager:view` or `local/servicemanager:manage`; rolling back needs `local/servicemanager:manage`.

![The history of a schema, with its parts numbered](asset:en/history.png)

1. Search by version.
2. **Date** limits the history to a period.
3. Tick a version to compare it.
4. The actions of a version: see its YAML, see the schema as it was and **Rollback**.

## Compare two versions

![Two versions ticked and the bar that compares them](asset:en/history-choose.png)

1. Tick two versions.
2. Press **Compare Versions** in the bar at the bottom.

![The comparison of two versions](asset:en/compare.png)

1. **What changed** says the changes in terms of the schema: green for what was added, red for what was removed, yellow for what changed. Press its title to fold it.
2. **Side by side** or **Unified**, and **Only the changes**, which folds the lines that did not change.
3. The lines of both versions, with a tint under what changed.
4. The arrows of the bar go from one change to the next.

## Roll back

Press **Rollback**, the round arrow, on an earlier version.

![The window that asks before a rollback](asset:en/rollback.png)

1. Press **Rollback** to confirm.

The role, the service and the functions are brought in line with that version. If the state you leave is not the newest version of the history, it is kept, once the rollback succeeds, with the reason **Backup before rollback**. This is the only way for a schema to go back to a lower version number.

## Where a version number comes from

| What you did | The version that is saved |
|---|---|
| Created a schema and left the version empty | 1.0.0 |
| Changed the definition and left the version empty | The highest the schema has had, with 1 added to its last number (1.0.3 becomes 1.0.4). |
| Changed the definition and wrote a version already used, or a lower one | The same. The page tells you which one it used. |
| Wrote a version higher than all of them | The one you wrote. |
| Changed only the name, the maintainer or the description | The version stays, and no row is added to the history. |

The plugin keeps the last 10 versions of each schema unless you change it in the [settings](page:reference/settings).
