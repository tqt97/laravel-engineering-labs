# Chuẩn Full-stack cho một Curriculum

Mỗi **feature branch** trong Laravel Engineering Lab phải đọc được độc lập; mỗi **final branch** phải là vertical slice đủ để chạy workshop sau khi cài dependency. Baseline vẫn phải có runtime/docs surface, nhưng không được kéo abstraction, constraint hay schema của phase sau về sớm.

## 1. Bề mặt bắt buộc trên mọi feature branch

```text
README.md
.env.example
composer.json
package.json
vite.config.js
config/<feature>.php hoặc config/lab-<feature>.php
app/...                                      # domain/application code của phase
routes/web.php
resources/views/...                          # training surface
resources/css/lab-shell.css hoặc shared portal CSS
resources/css/features/<feature>.css
resources/js/lab-shell.js hoặc shared portal JS
resources/js/features/<feature>.js
tests/...
docs/<feature>/README.md                     # hoặc docs/intermediate/<feature>/README.md
docs/<feature>/implementation-guide.md
docs/<feature>/database.md
docs/<feature>/deployment-guide.md
docs/<feature>/review-checklist.md
docs/<feature>/CHANGELOG.md
```

## 2. Database / Fixture contract

Nếu phase sở hữu relational state:

```text
database/migrations/...
app/Models/TrainingFixtures/...              # workshop fixture model
database/factories/TrainingFixtures/...
database/seeders/TrainingFixtures/...
database/seeders/DatabaseSeeder.php
```

Nếu phase không sở hữu relational state, **không tạo table/factory giả**. `database.md` phải nói rõ storage boundary và shared infrastructure nào chỉ được kế thừa từ portal.

## 3. Nguyên tắc UI

- Blade trình bày state/evidence, không chứa business rule quan trọng.
- JavaScript chỉ phục vụ interaction demo; server/domain vẫn là source of truth.
- CSS feature-specific phải namespace hoặc được load qua feature extension để tránh leak.
- Không expose secret/API token vào Blade hoặc JavaScript.
- UI phải biểu diễn được failure/partial/conflict/retry state, không thiết kế chỉ cho happy path.
- Responsive, keyboard focus, skip-link và semantic controls là yêu cầu mặc định.
- Final module tích hợp vào `main` phải kế thừa `layouts.lab-portal`, không copy topbar/sidebar/theme logic.

## 4. Config và ENV

Mỗi feature có prefix `LAB_<FEATURE>_*` tối thiểu:

```dotenv
LAB_<FEATURE>_ENABLED=true
LAB_<FEATURE>_DEMO_MODE=safe
LAB_<FEATURE>_TIMEOUT=5
```

Secret provider thật chỉ nằm server-side. Boolean ENV phải parse bằng `filter_var(..., FILTER_VALIDATE_BOOL)` hoặc equivalent, không cast `(bool) 'false'`.

## 5. Database

- Durable invariant phải được đẩy xuống unique/FK/check/exclusion/conditional-update khi database có thể bảo vệ nó.
- `database.md` tồn tại cả khi feature không cần relational DB.
- Concurrency phải mô tả transaction boundary, lock scope, deadlock/retry semantics.
- Money dùng integer minor unit nếu domain không yêu cầu fractional minor unit.
- Seeder chỉ tạo workshop fixture; migration/constraint là source of truth.
- Shared portal migration không được ghi là schema của feature con nếu feature không sở hữu nó.

## 6. Runtime flow

```mermaid
flowchart LR
    UI[Blade + feature JS] --> Route
    Route --> Controller
    Controller --> App[Application / Domain]
    App --> DB[(Database)]
    App --> IO[External / Queue / Cache]
    DB --> App
    IO --> App
    App --> Controller
    Controller --> UI
```

## 7. Shared layout contract trên `main`

```text
layouts.lab-portal
    ├── app.css → core tokens/base/layout/components/responsive
    ├── app.js  → layout + portal + runner + feature loader
    ├── @stack('head')
    ├── @stack('styles')
    └── @stack('scripts')
```

Feature final chỉ thêm extension khi thật sự cần:

```text
resources/views/labs/intermediate/features/<feature>.blade.php
resources/css/features/<feature>.css
resources/js/features/<feature>.js
```

`feature-loader.js` tự load CSS/JS theo key, nên merge final feature không được sửa `app.js` chỉ để đăng ký module mới.

## 8. Review order

1. Invariant/domain correctness.
2. Validation và authorization.
3. Transaction/concurrency/idempotency.
4. External IO timeout/retry/failure semantics.
5. Database ownership/index/constraints.
6. Factory/Seeder reproducibility.
7. Config/env/secret boundary.
8. Route/controller/view model.
9. Blade states.
10. JavaScript interaction/error state.
11. CSS isolation/responsive/accessibility.
12. Tests.
13. Docs/deployment/changelog/diff.
14. Merge-safety với `main`.
