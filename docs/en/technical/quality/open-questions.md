# Open questions

What the code, the change log and the history do not answer.

| ID | Question | Blocks | Asked | Answer |
| --- | --- | --- | --- | --- |
| Q-001 | How is the success of the plugin measured? | Goals of the vision | No |  |
| Q-002 | How many schemas must a site support? The dashboard draws at most 1000 (`classes/output/dashboard_page.php:37`). | RF-009 | No |  |
| Q-003 | Which level of accessibility must be reached, and who checks it? | Requirements catalogue | No |  |
| Q-004 | Who confirms the priority of the requirements? | Requirements catalogue | No |  |
| Q-005 | The addresses of the additional users are in the YAML of a schema and of its versions, whoever has `local/servicemanager:view` can export them, and the plugin declares and exports them as personal data but does not delete them. Is that acceptable? | RNF-004, UC-011 | No |  |
| Q-006 | Must creating, changing and deleting a schema, and making a token, leave a record in the log of Moodle? The plugin has no events of its own. | UC-001, UC-002, UC-009, UC-012 | No |  |
| Q-007 | Must a token expire? Today it lasts until it is replaced or deleted. | UC-012, R-002 | No |  |
| Q-008 | Who reads the result of the nightly validation? It is only in the log of the task. | UC-020 | No |  |
| Q-010 | Must a past version and the comparison of two need the capability of the history? The history needs `local/servicemanager:manage`; they open with `local/servicemanager:view`. | UC-014, UC-015 | Yes | No. The history, a past version and the comparison open with `local/servicemanager:view` or `local/servicemanager:manage`; rolling back needs `local/servicemanager:manage`. |
