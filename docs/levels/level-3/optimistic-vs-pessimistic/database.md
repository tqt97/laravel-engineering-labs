# Database — Optimistic vs pessimistic

## Ownership

Feature này không sở hữu relational state trong core demo. Trạng thái nếu có thuộc cache/external policy; không tạo table chỉ để thỏa checklist.

## Nguyên tắc

- Database guarantee không được thay bằng `exists()` application-only nếu invariant cần atomicity.
- Index phải phục vụ query/access pattern.
- Money dùng integer minor units.
- Concurrency lab phải test trên PostgreSQL/multi-worker khi behavior phụ thuộc lock/isolation.
