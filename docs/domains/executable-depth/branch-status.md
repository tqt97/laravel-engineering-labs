# Branch Status — Executable Domain Depth

| Domain | Branch | Nội dung |
|---|---|---|
| E-commerce | `feat/domain-depth/ecommerce-executable` | Checkout → Outbox → Order projection → Fulfillment fake provider → Reconciliation |
| Realtime | `feat/domain-depth/realtime-executable` | Message commit → Outbox → Room projection → Push fake provider → Reconciliation |
| Marketplace | `feat/domain-depth/marketplace-executable` | Marketplace order → Commission/payable → Outbox → Seller projection → Payout reconciliation |
| Finance | `feat/domain-depth/finance-executable` | Transfer → Outbox → Account projection → Bank instruction → Reconciliation |

## Shared failure scenarios

- `timeout_after_commit`
- `duplicate_event`
- `provider_timeout`
- `projection_gap`

Bốn nhánh đều giữ transaction boundary ở database và external side effect ở ngoài transaction. Queue được xem là at-least-once; projection/provider boundary bắt buộc idempotent.
