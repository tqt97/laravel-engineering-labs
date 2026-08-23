# Chuẩn Full-stack cho một Curriculum

Mỗi final branch trong Laravel Engineering Lab phải là một vertical slice có thể đọc và chạy độc lập sau khi cài dependency.

## 1. Bề mặt bắt buộc

```text
.env.example
config/<feature>.php
app/Http/Controllers/Labs/<Feature>DemoController.php
app/...                                      # domain/application code
routes/web.php
resources/views/<feature>/index.blade.php
resources/css/lab-shell.css
resources/css/features/<feature>.css
resources/js/lab-shell.js
resources/js/features/<feature>.js
database/migrations/...                      # khi sở hữu relational state
tests/Feature/Labs/<Feature>PageTest.php
docs/<feature>/README.md
docs/<feature>/database.md
docs/<feature>/implementation-guide.md
docs/<feature>/CHANGELOG.md
```

## 2. Nguyên tắc UI

- Blade trình bày state/evidence, không chứa business rule quan trọng.
- JavaScript chỉ phục vụ interaction demo; server/domain vẫn là source of truth.
- CSS feature-specific phải namespace theo feature để tránh leak.
- Không expose secret/API token vào Blade hoặc JavaScript.
- UI phải có thể biểu diễn failure/partial state, không thiết kế chỉ cho happy path.
- Responsive và keyboard focus là yêu cầu mặc định.

## 3. Config và ENV

Mỗi feature có prefix `LAB_<FEATURE>_*` tối thiểu gồm:

```dotenv
LAB_<FEATURE>_ENABLED=true
LAB_<FEATURE>_DEMO_MODE=safe
LAB_<FEATURE>_TIMEOUT=5
```

Secret provider thật phải được bổ sung dưới env riêng khi curriculum thực sự gọi provider, không hard-code trong config hoặc source.

## 4. Database

- Durable business invariant phải được đẩy xuống unique/FK/check/exclusion constraint khi database có thể bảo vệ nó.
- Có `database.md` ngay cả khi feature không cần relational DB; tài liệu phải giải thích storage boundary thay vì tạo table cho có.
- Với concurrency phải mô tả transaction boundary, lock scope, retry/deadlock semantics.
- Với money dùng integer minor unit nếu domain không yêu cầu fractional minor unit.

## 5. Runtime flow

```mermaid
flowchart LR
    UI[Blade + feature JS] --> Route
    Route --> Controller
    Controller --> App[Application / Domain]
    App --> DB[(Database)]
    App --> IO[External / Queue / Cache]
    App --> Controller
    Controller --> UI
```

## 6. Review order

1. Invariant/domain correctness.
2. Validation và authorization.
3. Transaction/concurrency/idempotency.
4. External IO timeout/retry/failure semantics.
5. Database index/constraints.
6. Config/env/secret boundary.
7. Controller/view model.
8. Blade states.
9. JavaScript interaction.
10. CSS responsive/accessibility.
11. Tests.
12. Docs/changelog/diff.
