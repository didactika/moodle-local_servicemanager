---
title: The dashboard
summary: The state of the web services, the health of the schemas, search, filters and the actions of the list.
order: 10
---

The dashboard lists the schemas and tells you whether the web services of the site answer. You reach it from **Site administration > Server > Web Service Manager > Dashboard**. It needs `local/servicemanager:view` or `local/servicemanager:manage`; the buttons that change something appear only with `local/servicemanager:manage`.

![The dashboard, with its parts numbered](asset:en/dashboard.png)

1. **Documentation**, **Export All**, **Import Schemas** and **New schema**.
2. How many schemas there are, and how many are Healthy, Warning or Critical.
3. The web services of the site and their protocols.
4. The search and the filters.
5. The schemas, with the actions of each one.

## The web services of the site

The line says **Operational**, **Disabled** or **No protocols enabled**, with a button for each protocol, marked when it is on. Moodle 4.0 offers REST, SOAP and XMLRPC; from Moodle 4.1 there is no XMLRPC. Someone who can change the configuration of the site can, from here:

- turn the web services on, or off after a confirmation: every web service of the site stops answering;
- turn each protocol on or off;
- press **Manage** to open the settings of Moodle.

Each change is saved as the administration of Moodle saves it, and appears in the log of configuration changes.

## Search and filters

**Search by name...** narrows the list as you type, looking in the name, the schema ID and the version; **Esc** clears it. **Status** and **Last Modified** narrow it further:

![The Status menu, with the number of schemas of each status](asset:en/dashboard-filters.png)

1. Open **Status** and tick one or more statuses. The number next to each one counts the schemas inside the search and the date.

**Validation** narrows the list to the schemas whose last nightly validation found errors (**With errors**) or only warnings (**With warnings**); those schemas also carry the badge **Validation failed** or **Validation warnings** next to their status.

**Last Modified** takes today, the last seven days, the current month, the last thirty days or two dates. What you ask for is kept in the address, so a link that you share shows the same list. The reload button at the end of the row removes the search and every filter. On a narrow screen the menus are gathered in **Filters**.

## The list

Each row has the buttons **View**, **Edit** (a gear on Moodle 4.0, a pencil from 4.5), **Version History** and a menu with **Export**, **Disable** or **Enable** and **Delete**. Without `local/servicemanager:manage`, a row has **View**, **Version History** and **Export**. Under the list, **Rows per page** and the arrows move between pages.

## Several schemas at once

![Two schemas ticked and the bar of actions](asset:en/dashboard-selection.png)

1. Tick the schemas, or the box of the header for all of them.
2. Use the bar at the bottom: **Enable**, **Disable**, **Export** or **Delete**, which asks you to confirm. The cross clears the choice.
