# Review Checklist

- [ ] Business/command/event/idempotency identities không bị trộn lẫn.
- [ ] Aggregate + Outbox nằm cùng DB transaction.
- [ ] Không gọi network trong transaction dài.
- [ ] Unique constraint bảo vệ invariant, không chỉ `exists()` trong PHP.
- [ ] Consumer an toàn với duplicate delivery.
- [ ] Projection reject version gap/out-of-order.
- [ ] Money dùng integer minor units khi có giá trị tiền.
- [ ] Provider timeout có trạng thái `unknown` + reconciliation.
- [ ] Queue timeout/retry_after phù hợp.
- [ ] Correlation ID đi qua async boundary.
- [ ] View/JS không chứa secret hoặc business invariant.
- [ ] Có test cho happy path, duplicate và failure recovery.
