# Database — Import Preview

Phase `invariant-safe` có relational state.

## Tables
- `lab_import_preview` — fixture model `LabImportPreviewRecord`.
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
