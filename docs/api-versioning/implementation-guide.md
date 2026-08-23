# Hướng dẫn triển khai — API Versioning & Backward Compatibility

## 1. Mục tiêu runtime

Trang demo: `GET /labs/api-versioning`. Final branch: `feat/api-versioning/deprecation-policy`.

Invariant bắt buộc: **Contract v1 đã publish không được âm thầm đổi semantic; v2 có adapter/mapping rõ.**

## 2. Cấu trúc feature

```text
config/api-versioning.php
app/Http/Controllers/Labs/ApiVersioningDemoController.php
app/...                     # domain/application implementation của curriculum
routes/web.php
resources/views/api-versioning/index.blade.php
resources/css/features/api-versioning.css
resources/js/features/api-versioning.js
database/migrations/...     # khi feature sở hữu relational state
tests/...
docs/api-versioning/
```

## 3. Config và ENV

```dotenv
LAB_API_VERSIONING_ENABLED=true
LAB_API_VERSIONING_DEMO_MODE=safe
LAB_API_VERSIONING_TIMEOUT=5
```

- `ENABLED`: cho phép bật/tắt demo surface.
- `DEMO_MODE`: mặc định `safe`; không gọi external side effect thật từ UI demo.
- `TIMEOUT`: budget minh họa cho IO; production phải align timeout/retry/backoff theo dependency thật.
- Secret/API token phải nằm trong environment/secret manager, **không đưa vào JS hoặc Blade**.

## 4. View / CSS / JavaScript

Blade chỉ trình bày state và learning evidence; business decision không được đặt trong JavaScript. CSS riêng giữ namespace `api-versioning`. JavaScript chỉ điều khiển interaction demo, không thay thế validation/domain test phía server.

## 5. Database

Core feature không cần relational state. `database.md` giải thích storage boundary và lý do không tạo table.

## 6. Luồng request

```mermaid
sequenceDiagram
    participant U as Người dùng
    participant V as Blade + JS
    participant C as Controller
    participant A as Application/Domain
    participant D as DB / External Boundary
    U->>V: mở lab / tương tác
    V->>C: GET /labs/api-versioning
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
php artisan test --filter=ApiVersioning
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
