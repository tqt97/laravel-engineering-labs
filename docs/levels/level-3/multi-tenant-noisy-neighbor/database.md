# Database — Multi-tenant noisy neighbor

## Ownership

Final phase có feature-owned relational schema, unique/index và fixture để minh họa state/invariant.

## Nguyên tắc

- Database guarantee không được thay bằng `exists()` application-only nếu invariant cần atomicity.
- Index phải phục vụ query/access pattern.
- Money dùng integer minor units.
- Concurrency lab phải test trên PostgreSQL/multi-worker khi behavior phụ thuộc lock/isolation.
