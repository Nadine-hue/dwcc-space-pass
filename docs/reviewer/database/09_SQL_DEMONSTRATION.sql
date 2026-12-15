-- DWCC Space Pass read-only MySQL Workbench demonstrations.
-- Select the intended local development schema in Workbench before running.
-- Do not share screenshots containing personal data. All statements below are SELECT only.

-- 01. Connection and MySQL version
SELECT DATABASE() AS active_database, VERSION() AS mysql_version;

-- 02. Base table inventory
SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_TYPE = 'BASE TABLE' ORDER BY TABLE_NAME;

-- 03. Column inventory per table
SELECT TABLE_NAME, COUNT(*) AS column_count FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() GROUP BY TABLE_NAME ORDER BY TABLE_NAME;

-- 04. Applied migration history
SELECT migration, batch FROM migrations ORDER BY batch, migration;

-- 05. Role catalog
SELECT code, name FROM roles ORDER BY code;

-- 06. Department catalog
SELECT code, name FROM departments ORDER BY code;

-- 07. Office and manager role
SELECT o.code AS office_code, r.code AS manager_role FROM offices o JOIN roles r ON r.id = o.manager_role_id ORDER BY o.code;

-- 08. Account verification totals
SELECT COUNT(*) AS accounts, SUM(email_verified_at IS NOT NULL) AS verified_accounts, SUM(active = 1) AS active_accounts FROM users;

-- 09. Active assignment counts
SELECT d.code AS department_code, r.code AS role_code, COUNT(*) AS active_assignments FROM personnel_assignments pa JOIN departments d ON d.id = pa.department_id JOIN roles r ON r.id = pa.role_id WHERE pa.active = 1 GROUP BY d.code, r.code ORDER BY d.code, r.code;

-- 10. Resource catalog sample
SELECT o.code AS office_code, r.kind, r.code AS resource_code, r.name AS resource_name, r.active FROM resources r JOIN offices o ON o.id = r.office_id ORDER BY o.code, r.kind, r.code LIMIT 20;

-- 11. Resource counts by office and kind
SELECT o.code AS office_code, r.kind, COUNT(*) AS resource_count FROM resources r JOIN offices o ON o.id = r.office_id GROUP BY o.code, r.kind ORDER BY o.code, r.kind;

-- 12. Resource-code counters
SELECT o.code AS office_code, s.kind, s.last_number FROM resource_code_sequences s JOIN offices o ON o.id = s.office_id ORDER BY o.code, s.kind;

-- 13. Requests by current status
SELECT type, status, COUNT(*) AS request_count FROM requests WHERE parent_request_id IS NULL GROUP BY type, status ORDER BY type, status;

-- 14. Recent parent request references
SELECT public_reference, type, status, classification, starts_at, ends_at FROM requests WHERE parent_request_id IS NULL ORDER BY id DESC LIMIT 10;

-- 15. Facility reservations and resources
SELECT q.public_reference, r.code AS facility_code, q.classification, q.starts_at, q.ends_at, q.status FROM requests q JOIN resources r ON r.id = q.facility_resource_id WHERE q.type = 'Facility' ORDER BY q.id DESC LIMIT 10;

-- 16. Linked equipment parent-child pairs
SELECT p.public_reference AS facility_reference, c.public_reference AS equipment_reference, c.status AS child_status FROM requests c JOIN requests p ON p.id = c.parent_request_id WHERE p.type = 'Facility' AND c.type = 'Equipment' ORDER BY p.id DESC LIMIT 10;

-- 17. Requested equipment items
SELECT q.public_reference, r.code AS equipment_code, i.requested_quantity, i.released_quantity, i.returned_quantity, i.lost_quantity FROM request_items i JOIN requests q ON q.id = i.request_id JOIN resources r ON r.id = i.resource_id ORDER BY i.id DESC LIMIT 20;

-- 18. Equipment demand by resource
SELECT r.code AS equipment_code, SUM(i.requested_quantity) AS requested_units FROM request_items i JOIN resources r ON r.id = i.resource_id GROUP BY r.id, r.code ORDER BY requested_units DESC, r.code LIMIT 10;

-- 19. Resources never requested
SELECT r.code, r.kind FROM resources r WHERE NOT EXISTS (SELECT 1 FROM request_items i WHERE i.resource_id = r.id) AND NOT EXISTS (SELECT 1 FROM requests q WHERE q.facility_resource_id = r.id) ORDER BY r.code LIMIT 20;

-- 20. Requests by department
SELECT d.code AS department_code, COUNT(*) AS parent_requests FROM departments d LEFT JOIN requests q ON q.department_id = d.id AND q.parent_request_id IS NULL GROUP BY d.id, d.code ORDER BY d.code;

-- 21. Approval decisions by stage
SELECT stage_key, decision, COUNT(*) AS decision_count FROM request_approvals GROUP BY stage_key, decision ORDER BY stage_key, decision;

-- 22. Recent approval evidence
SELECT q.public_reference, ra.stage_key, ra.workflow_round, ra.decision, ra.occurred_at FROM request_approvals ra JOIN requests q ON q.id = ra.request_id ORDER BY ra.id DESC LIMIT 15;

-- 23. Signed document evidence counts
SELECT aa.stage_key, COUNT(aad.id) AS signed_document_rows FROM approval_actions aa LEFT JOIN approval_action_documents aad ON aad.approval_action_id = aa.id GROUP BY aa.stage_key ORDER BY aa.stage_key;

-- 24. Document version counts
SELECT rd.kind, COUNT(DISTINCT rd.id) AS documents, COUNT(dv.id) AS versions FROM request_documents rd LEFT JOIN document_versions dv ON dv.document_id = rd.id GROUP BY rd.kind ORDER BY rd.kind;

-- 25. Appeals by status
SELECT status, COUNT(*) AS appeal_count FROM appeals GROUP BY status ORDER BY status;

-- 26. Appealed request status
SELECT q.public_reference, q.status AS request_status, a.status AS appeal_status, a.submitted_at, a.resolved_at FROM appeals a JOIN requests q ON q.id = a.request_id ORDER BY a.id DESC LIMIT 10;

-- 27. Request event types
SELECT event_type, COUNT(*) AS event_count FROM request_events GROUP BY event_type ORDER BY event_count DESC, event_type;

-- 28. Requester decision cycle status
SELECT status, COUNT(*) AS cycle_count FROM requester_decision_cycles GROUP BY status ORDER BY status;

-- 29. Linked item decisions by office
SELECT o.code AS office_code, d.decision, COUNT(*) AS item_decisions FROM request_item_decisions d JOIN offices o ON o.id = d.office_id GROUP BY o.code, d.decision ORDER BY o.code, d.decision;

-- 30. Equipment movement totals
SELECT type, SUM(quantity) AS units, COUNT(*) AS movement_rows FROM equipment_movements GROUP BY type ORDER BY type;

-- 31. Outstanding equipment by resource
SELECT r.code AS equipment_code, SUM(i.released_quantity - i.returned_quantity - i.lost_quantity) AS outstanding_units FROM request_items i JOIN resources r ON r.id = i.resource_id GROUP BY r.id, r.code HAVING outstanding_units > 0 ORDER BY outstanding_units DESC, r.code;

-- 32. Damage/loss incident totals
SELECT type, SUM(quantity) AS affected_units, COUNT(*) AS incident_rows FROM equipment_incidents GROUP BY type ORDER BY type;

-- 33. Active schedule restrictions
SELECT r.code AS resource_code, COUNT(*) AS active_blocks FROM schedule_blocks b JOIN resources r ON r.id = b.resource_id WHERE b.active = 1 GROUP BY r.id, r.code ORDER BY active_blocks DESC, r.code LIMIT 20;

-- 34. Temporary unavailability totals
SELECT r.code AS resource_code, SUM(u.quantity) AS restricted_units FROM resource_unavailability u JOIN resources r ON r.id = u.resource_id WHERE u.active = 1 AND u.ends_at > NOW() GROUP BY r.id, r.code ORDER BY restricted_units DESC, r.code LIMIT 20;

-- 35. Unread notifications by type
SELECT type, COUNT(*) AS unread_count FROM notifications WHERE read_at IS NULL GROUP BY type ORDER BY unread_count DESC, type;

-- 36. Audit action totals
SELECT action, COUNT(*) AS event_count FROM audit_events GROUP BY action ORDER BY event_count DESC, action LIMIT 20;

-- 37. Physical foreign keys
SELECT TABLE_NAME, CONSTRAINT_NAME, REFERENCED_TABLE_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL GROUP BY TABLE_NAME, CONSTRAINT_NAME, REFERENCED_TABLE_NAME ORDER BY TABLE_NAME, CONSTRAINT_NAME;

-- 38. Unique constraints
SELECT TABLE_NAME, CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND CONSTRAINT_TYPE = 'UNIQUE' ORDER BY TABLE_NAME, CONSTRAINT_NAME;

-- 39. Index inventory
SELECT TABLE_NAME, INDEX_NAME, GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX SEPARATOR ', ') AS indexed_columns FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() GROUP BY TABLE_NAME, INDEX_NAME ORDER BY TABLE_NAME, INDEX_NAME;

-- 40. CHECK constraints
SELECT tc.TABLE_NAME, tc.CONSTRAINT_NAME, cc.CHECK_CLAUSE FROM information_schema.TABLE_CONSTRAINTS tc JOIN information_schema.CHECK_CONSTRAINTS cc ON cc.CONSTRAINT_SCHEMA = tc.CONSTRAINT_SCHEMA AND cc.CONSTRAINT_NAME = tc.CONSTRAINT_NAME WHERE tc.TABLE_SCHEMA = DATABASE() AND tc.CONSTRAINT_TYPE = 'CHECK' ORDER BY tc.TABLE_NAME, tc.CONSTRAINT_NAME;

-- 41. Potential overlapping facility rows
SELECT a.public_reference AS first_reference, b.public_reference AS second_reference, r.code AS facility_code FROM requests a JOIN requests b ON b.facility_resource_id = a.facility_resource_id AND b.id > a.id JOIN resources r ON r.id = a.facility_resource_id WHERE a.type = 'Facility' AND b.type = 'Facility' AND a.status IN ('Submitted', 'Pending Approval', 'Approved') AND b.status IN ('Submitted', 'Pending Approval', 'Approved') AND a.starts_at < b.ends_at AND a.ends_at > b.starts_at ORDER BY a.id, b.id LIMIT 20;
