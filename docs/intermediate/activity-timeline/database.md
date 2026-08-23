# Database — Recent activity / timeline ổn định

## Storage decision

Core scenario là derived/policy computation nên không tạo relational table bắt buộc. Nếu production cần audit/history, thêm append-only event/evidence table thay vì ép core computation vào DB.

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
