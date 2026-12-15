# SQL Demonstration Guide

These are **41 executable, read-only MySQL SELECT queries** for the implemented schema. In MySQL Workbench, connect to an authorized local database, select the correct schema, and run one numbered statement at a time from [the SQL file](./09_SQL_DEMONSTRATION.sql). Do not run on a production database without authorization. Results vary with data; an empty result is often legitimate. Avoid showing personal information, file paths or notification JSON in screenshots. The queries intentionally use aggregate or non-personal columns where possible.

| # | Demonstration | Purpose and expected result |
|---:|---|---|
| 1 | Connection and MySQL version | One row identifying the currently selected database and server version. |
| 2 | Base table inventory | One row per actual table; 38 in the inspected database. |
| 3 | Column inventory per table | Column counts for all 38 tables; totals 370. |
| 4 | Applied migration history | The 12 migrations recorded as applied locally. |
| 5 | Role catalog | The 11 implemented role labels; no user records. |
| 6 | Department catalog | The eight department references. |
| 7 | Office and manager role | Five offices and their manager-role codes. |
| 8 | Account verification totals | Aggregate account counts; no names, emails or password hashes. |
| 9 | Active assignment counts | Number of active Adviser/Dean assignments by department and role. |
| 10 | Resource catalog sample | Up to 20 resources with office and system code; may include legacy codes. |
| 11 | Resource counts by office and kind | Independent catalog counts by office and Facility/Equipment kind. |
| 12 | Resource-code counters | One stored allocation cursor per office and resource kind. |
| 13 | Requests by current status | Parent requests grouped by current lifecycle state. |
| 14 | Recent parent request references | Ten latest parent requests without requester identity. |
| 15 | Facility reservations and resources | Facility request slots and resource codes. |
| 16 | Linked equipment parent-child pairs | Linked Equipment children and their Facility parents. |
| 17 | Requested equipment items | Up to 20 equipment allocations and accountability balances. |
| 18 | Equipment demand by resource | Most frequently requested equipment resources by total units. |
| 19 | Resources never requested | Catalog resources with no current request reference; subquery example. |
| 20 | Requests by department | Parent-request counts including departments with zero. |
| 21 | Approval decisions by stage | Recorded decision totals; may include multiple workflow rounds. |
| 22 | Recent approval evidence | Recent approval history without exposing actor identity or remarks. |
| 23 | Signed document evidence counts | How many exact document-version evidence rows were linked per stage. |
| 24 | Document version counts | Document categories and retained version totals; no file paths/content. |
| 25 | Appeals by status | Counts of pending, authorized and denied appeal records. |
| 26 | Appealed request status | Latest appeal rows compared with the request's current status. |
| 27 | Request event types | Request lifecycle event frequencies. |
| 28 | Requester decision cycle status | Linked-item requester decision cycles by state. |
| 29 | Linked item decisions by office | Counts of item-level decisions by office and decision. |
| 30 | Equipment movement totals | Released, returned and lost unit totals from the movement ledger. |
| 31 | Outstanding equipment by resource | Resources with positive recorded outstanding custody; not a full availability calculation. |
| 32 | Damage/loss incident totals | Incident counts and affected quantities. |
| 33 | Active schedule restrictions | Institutional blocks per resource; may be empty. |
| 34 | Temporary unavailability totals | Active future/ongoing restrictions; sum is not peak concurrent quantity. |
| 35 | Unread notifications by type | Unread in-system notification counts without message content. |
| 36 | Audit action totals | Most frequent audited actions; no actor or JSON details. |
| 37 | Physical foreign keys | One row per physical FK constraint; 76 in the inspected database. |
| 38 | Unique constraints | The 34 non-primary unique constraints. |
| 39 | Index inventory | The 146 physical indexes with ordered columns. |
| 40 | CHECK constraints | The 25 live CHECK expressions. |
| 41 | Potential overlapping facility rows | Potential current blocking-status overlaps. Empty is expected in healthy data; this is a diagnostic approximation, not the full service rule. |

## Talking points

- Queries 2–3 and 37–40 prove the structure rather than relying on old ERD files. Query 37 counts **constraints**, not FK columns (two composite FKs span multiple columns).
- JOINs connect tables using their real FKs (for example queries 7, 16 and 22). LEFT JOINs keep parent rows with no child rows (queries 20 and 24). Subqueries appear in query 19.
- GROUP BY and aggregates summarize patterns without revealing individual users (queries 8, 13, 21, 30 and others).
- Query 41 is a *diagnostic candidate check*, not a replacement for the application's exact availability logic; it only examines three blocking statuses and parent Facility rows. A conflict or lack of conflict here does not prove the whole reservation system is correct.
- Query 34 sums all active future unavailability rows, not the **peak simultaneous** restriction; use the application service for an exact availability answer.
- Query 31 is outstanding custody from item counters, not final physical availability. The application also accounts for reserved, unavailable and time-bound quantities.
