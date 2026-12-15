# Database Constraint Test Results

All tests used synthetic records in `dwcc_space_pass_validation` only. The application database was not used. Tests that were expected to fail were rolled back or isolated so the validation fixture remained usable.

## Results

| Test | Result | Enforcement |
|---|---|---|
| Duplicate user email | PASS — rejected, MySQL 1062 | Database unique key |
| Invalid user role foreign key | PASS — rejected, MySQL 1452 | Database foreign key |
| Duplicate resource code | PASS — rejected, MySQL 1062 | Database unique key |
| Duplicate request reference | PASS — rejected, MySQL 1062 | Database unique key |
| Duplicate linked equipment child | PASS — rejected, MySQL 1062 | Database unique nullable parent key |
| Invalid request status | PASS — rejected, MySQL 3819 | Database CHECK |
| Invalid non-null date interval | PASS — rejected, MySQL 3819 | Database CHECK |
| Zero requested quantity | PASS — rejected, MySQL 3819 | Database CHECK |
| Release greater than requested quantity | PASS — rejected, MySQL 3819 | Database CHECK |
| Return greater than released quantity | PASS — rejected, MySQL 3819 | Database CHECK |
| Duplicate document version | PASS — rejected, MySQL 1062 | Database unique key |
| Duplicate signature version | PASS — rejected, MySQL 1062 | Database unique key |
| Duplicate global setting | PASS — rejected, MySQL 1062 | Database unique key |
| Duplicate user preference | PASS — rejected, MySQL 1062 | Database unique key |
| Restricted deletion of historical user | PASS — rejected, MySQL 1451 | Database foreign key / RESTRICT |
| Duplicate idempotency key | PASS — rejected, MySQL 1062 | Database unique key |
| Separate approval workflow round | PASS — accepted; two approval rows exist | Database unique key permits new round |
| Duplicate approval stage/role/round | PASS — rejected | Database unique key |
| Wrong logical current document version | PASS — rejected, MySQL 1452; current version remained unchanged | Composite foreign key |

## Boundary of these tests

The database tests do not claim that Laravel authorization, approval routing, exact facility overlap locking, equipment allocation transactions, signature legal validity, notification delivery, or status-transition services are implemented. Those remain application-level tests for the migration and implementation phases.

The database can enforce row identity, basic domains, quantities, uniqueness, ownership references, and historical deletion restrictions. Laravel services must enforce cross-row consistency such as resource kind matching request type, request-item/resource kind, movement/resource/request-item consistency, incident/movement consistency, signer/action/signature ownership, request revision invalidation, self-parent and cycle prevention, exact overlap conflict checks, and all-or-nothing linked-request operations.
