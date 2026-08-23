# Verification — Order Events & Transactional Outbox

- Static syntax: chạy bằng `php -l`.
- Runtime Laravel/PHPUnit: cần Composer dependencies.
- Git ancestry: tất cả phase phải tuyến tính từ `main`.
- Review trọng tâm: invariant, transaction boundary, async semantics, retry/idempotency và evidence.
