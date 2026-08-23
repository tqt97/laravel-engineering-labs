# Review — Mở rộng curriculum theo 4 Level

## Phạm vi

Vòng này bổ sung 82 case mới theo Level 1–4 và 246 branch curriculum. Mục tiêu là tăng độ phủ từ bài dễ demo đến reliability/system design nhưng vẫn giữ contract: **problem → invariant → failure → evidence → design decision → trade-off**.

## Kết quả cấu trúc

- 82/82 curriculum có `baseline`, `invariant-safe`, `final`.
- 246/246 branch giữ ancestry tuyến tính.
- 82/82 final module được tích hợp vào `main` qua recursive `LabRegistry`.
- 82/82 có config/env, test, feature view/CSS/JS extension, README, implementation guide, database guide, deployment guide, review checklist và changelog.
- 64 curriculum sở hữu relational schema có Model/Factory/Seeder.
- 18 curriculum chủ đích stateless/policy/cache/external-boundary và có database decision giải thích rõ.

## Database

`python scripts/verify-database-fixtures.py` kiểm tra migration → fixture model → factory → seeder và aggregate seeder. Kết quả tại thời điểm review: 93 migration tables, 90 fixture models, 0 lỗi.

## UI / Portal

Registry được mở từ `app/Labs/Intermediate` sang recursive discovery trong `app/Labs`, nên Level 1–4 tự xuất hiện trên portal. Category được nhóm thành bốn level và badge có token riêng nhưng vẫn kế thừa shared Lab Portal layout/assets.

## Static verification

- 421 PHP files thuộc phần Level 1–4/migration/fixture/test đã qua `php -l`.
- 82 JavaScript feature modules đã qua `node --check`.
- `scripts/verify-level-curricula.py`: PASS.
- `scripts/verify-database-fixtures.py`: PASS.
- `scripts/verify-main-layout.sh`: PASS.
- `scripts/verify-intermediate-labs.sh`: PASS.
- `git diff --check`: PASS.

## Runtime gap

Không ghi nhận PHPUnit/migration/Vite runtime là PASS khi môi trường chưa có Composer/vendor/node_modules. Các lab concurrency/locking/isolation phải được xác minh trên PostgreSQL + multi-worker runtime thay vì chỉ SQLite hoặc `artisan serve`.

## Review chuyên môn

Các executable modules ở `main` là **training simulators** để nhìn evidence và reasoning. Với Level 3–4, production implementation cần tiếp tục gắn với database engine, queue broker, Redis, object storage, tracing backend hoặc external provider thực tế. Không được coi simulator là drop-in production code.
