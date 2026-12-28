---
title: Installation
summary: Requirements, how to install the plugin, how to update it and how to remove it.
order: 10
---

## Requirements

This page is for Moodle 4.0 to 5.2, which use the releases that end in `-m400` and need PHP 7.4 or later. For Moodle 5.3 see [compatibility](page:reference/compatibility).

## Install

Download the ZIP of a `-m400` release, go to **Site administration > Plugins > Install plugins**, upload the file and follow the prompts.

To install from Git, put the branch `MOODLE_400_STABLE` in `local/servicemanager` (in `public/local/servicemanager` from Moodle 5.1, which serves its code from the `public` folder) and run:

```bash
php admin/cli/upgrade.php
```

## Who can use it

Creating and changing schemas needs `local/servicemanager:manage`, which only the site administrators have by default. Looking at them needs `local/servicemanager:view`, which managers have; whoever has `local/servicemanager:manage` can also look at everything that `local/servicemanager:view` opens. See [permissions](page:reference/permissions).

The next step is the [quick start](page:getting-started/quick-start).

## Update

After you update the code, open **Site administration > Notifications** (or run `php admin/cli/upgrade.php`). Moodle registers the web service functions of the plugin when its version changes, so skipping the upgrade makes the fields that suggest as you type fail.

## Uninstall

Uninstalling the plugin deletes every schema first, and with each one its service user, role, service and token. Consumers that call Moodle with those tokens stop working. [Export the schemas](page:guides/administrators/import-and-export) before, if you may need them again.
