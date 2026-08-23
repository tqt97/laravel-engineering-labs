# Hướng dẫn triển khai — Zero-downtime Database Migration

## 1. Mục tiêu runtime

Trang demo: `GET /labs/zero-downtime-migration`. Final branch: `feat/zero-downtime-migration/contract-schema`.

Invariant bắt buộc: **Trong rollout window, cả old và new application version đều đọc/ghi được dữ liệu hợp lệ.**

## 2. Cấu trúc feature

```text
config/zero-downtime-migration.php
app/Http/Controllers/Labs/ZeroDowntimeMigrationDemoController.php
app/...                     # domain/application implementation của curriculum
routes/web.php
resources/views/zero-downtime-migration/index.blade.php
resources/css/features/zero-downtime-migration.css
resources/js/features/zero-downtime-migration.js
database/migrations/...     # khi feature sở hữu relational state
tests/...
docs/zero-downtime-migration/
```

## 3. Config và ENV

```dotenv
LAB_ZERO_DOWNTIME_MIGRATION_ENABLED=true
LAB_ZERO_DOWNTIME_MIGRATION_DEMO_MODE=safe
LAB_ZERO_DOWNTIME_MIGRATION_TIMEOUT=5
```

- `ENABLED`: cho phép bật/tắt demo surface.
- `DEMO_MODE`: mặc định `safe`; không gọi external side effect thật từ UI demo.
- `TIMEOUT`: budget minh họa cho IO; production phải align timeout/retry/backoff theo dependency thật.
- Secret/API token phải nằm trong environment/secret manager, **không đưa vào JS hoặc Blade**.

## 4. View / CSS / JavaScript

Blade chỉ trình bày state và learning evidence; business decision không được đặt trong JavaScript. CSS riêng giữ namespace `zero-downtime-migration`. JavaScript chỉ điều khiển interaction demo, không thay thế validation/domain test phía server.

## 5. Database

Feature này có relational state; đọc `database.md` và migration để hiểu unique/index/FK/transaction boundary.

## 6. Luồng request

```mermaid
sequenceDiagram
    participant U as Người dùng
    participant V as Blade + JS
    participant C as Controller
    participant A as Application/Domain
    participant D as DB / External Boundary
    U->>V: mở lab / tương tác
    V->>C: GET /labs/zero-downtime-migration
    C->>A: đọc config + chuẩn bị view model
    A->>D: IO chỉ khi use case thực yêu cầu
    D-->>A: result/evidence
    A-->>C: canonical state
    C-->>V: render
```

## 7. Lưu ý production

1. Không dùng demo JS làm nguồn business truth.
2. Validate/authorize ở server boundary.
3. Bảo vệ invariant ở database nếu invariant mang tính dữ liệu/concurrency.
4. External IO phải có timeout; retry chỉ transient failure và phải xét idempotency.
5. Log correlation/reason code nhưng tránh secret/PII.
6. UI phải render được failure/partial state, không chỉ happy path.
7. Khi đổi schema, cập nhật migration + `database.md` + rollback/roll-forward strategy.

## 8. Kiểm tra

```bash
npm install
npm run build
php artisan test --filter=ZeroDowntimeMigration
```

Static checks có thể chạy bằng script của repo; runtime checks cần Composer/vendor và Node dependencies.

## 9. Khi review PR

Review theo thứ tự: invariant → validation/auth → transaction/concurrency → IO failure → config/env → view state → JS behavior → CSS responsive → tests → docs/changelog.


## Database fixture & seed data

Final branch có fixture layer chuẩn Laravel để tái lập demo/test:

```bash
php artisan migrate:fresh --seed
```

- Models: `app/Models/TrainingFixtures/`
- Factories: `database/factories/TrainingFixtures/`
- Seeders: `database/seeders/TrainingFixtures/`
- Root seeder: `database/seeders/DatabaseSeeder.php`

Factory/seeder chỉ phục vụ fixture và scenario bootstrap; invariant vẫn phải được bảo vệ ở domain/database constraint, không được suy ra correctness từ seed data.
