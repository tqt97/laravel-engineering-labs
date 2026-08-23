# Database — Realtime Presence Room

## Quyết định

Core flow của bài này **không sở hữu relational table bắt buộc**. State phù hợp hơn với cache TTL, realtime presence, external provider hoặc policy evaluation.

## Lưu ý

- Không tạo table giả để đạt checklist.
- Nếu cần audit dài hạn, tách audit/event store thành capability khác.
- Document TTL, eviction, reconnect và stale-state semantics.
