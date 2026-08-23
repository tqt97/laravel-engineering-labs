# Database — Notification preference inheritance

## Storage decision

Có relational state minh họa qua migration `database/migrations/2026_08_23_180029_create_lab_notification_preference_table.php` và table `lab_notification_preference`.

## Ownership

Feature sở hữu state phục vụ invariant của chính nó; không đọc/ghi table feature khác trực tiếp trong lab.

## Invariant ở database

- Business identity cần unique key khi duplicate có thể gây side effect.
- `version` dùng cho optimistic concurrency khi update cạnh tranh.
- `expires_at` chỉ là dữ liệu; expiration cần query/scheduler/worker rõ ràng.
- JSON `payload` dùng để minh họa evidence, không thay schema domain production.

## Transaction boundary

Transaction chỉ bao quanh database state cần atomic. Không giữ DB transaction mở trong lúc gọi HTTP/provider chậm.

## Index review

Production phải dùng `EXPLAIN (ANALYZE, BUFFERS)` trên PostgreSQL cho query nóng trước khi chốt index.
