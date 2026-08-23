# Database — Read Replica Lag

Phase `invariant-safe` có relational state.

## Tables
- `lab_read_replica_lag` — fixture model `LabReadReplicaLagRecord`.
- `lab_stock_items` — fixture model `LabStockItemsRecord`.
- `lab_idempotency_receipts` — fixture model `LabIdempotencyReceiptsRecord`.

## Fixture
`php artisan migrate:fresh --seed`

## Review
- Business key/unique constraint.
- Foreign key/lifecycle.
- Index theo query path.
- Transaction/lock scope.
- Retry/deadlock/idempotency.
- Migration là source of truth; ERD chỉ để orientation.
