# Merge Contract cho Final Curriculum

Mục tiêu của `main` là một **Lab Portal chạy được**, còn `feat/*` giữ lịch sử học tập. Không merge cơ học toàn bộ ancestry của curriculum vào `main`.

## Quy tắc namespace

Một final curriculum mới phải ưu tiên chỉ thêm file dưới namespace riêng:

```text
app/Labs/Intermediate/<Feature>Lab.php
config/lab-<feature>.php
database/migrations/<timestamp>_...php
tests/Feature/Intermediate/<Feature>LabTest.php
docs/intermediate/<feature>/...
```

Không cần sửa `routes/web.php`, controller, Blade hoặc JavaScript trung tâm. `LabRegistry` tự discover mọi class `*Lab.php` implement `ExecutableLab`.

## Điều kiện để main tự nhận feature

1. Class nằm trong `App\Labs\Intermediate`.
2. Implement `ExecutableLab` trực tiếp hoặc kế thừa `AbstractIntermediateLab`.
3. `key()` duy nhất, kebab-case.
4. Config `lab-<key>.enabled` không bị tắt.
5. `controls()` chỉ mô tả input; business invariant ở PHP/domain/database.
6. `run()` trả `outcome`, `metrics`, `evidence`.
7. Migration/table có namespace riêng, không đụng table curriculum khác.

## Cách tích hợp khuyến nghị

Không merge cả ba phase:

```bash
# Không khuyến nghị
git merge feat/coupon-concurrency/final
```

Thay vào đó review diff rồi lấy final module:

```bash
git diff main..feat/coupon-concurrency/final -- \
  app/Labs/Intermediate/CouponConcurrencyLab.php \
  config/lab-coupon-concurrency.php \
  database/migrations \
  tests/Feature/Intermediate/CouponConcurrencyLabTest.php \
  docs/intermediate/coupon-concurrency
```

Trong repo này, `main` đã tích hợp chọn lọc 30 final module theo contract trên.

## Vì sao cách này ít conflict

```mermaid
flowchart LR
    F[Final feature branch] --> C[Convention files]
    C --> R[LabRegistry auto discover]
    R --> P[Shared Portal]
    P --> V[Shared Blade]
    P --> J[Shared JS evidence renderer]
```

Feature không cần thêm route riêng, không thêm controller riêng và không copy layout. Vì vậy số lượng curriculum tăng nhưng central files gần như không đổi.
