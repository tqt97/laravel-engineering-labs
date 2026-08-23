# Payment reconciliation — Training Guide

## 1. Vấn đề thực tế

Provider/bank statement và DB local có thể lệch trạng thái hoặc số tiền.

Đây là case trung cấp vì business rất dễ hiểu nhưng khi có concurrency, retry, stale data hoặc nhiều actor thì implementation CRUD thông thường không còn đủ an toàn.

## 2. Invariant cần bảo vệ

> **Chỉ auto-match khi identity + amount + currency đạt policy; còn lại vào exception queue.**

Nếu không nói được invariant trước khi chọn pattern, team rất dễ thêm abstraction nhưng vẫn giữ bug correctness.

## 3. Learning outcome

- Nhận diện pressure trước khi refactor.
- Phân biệt application check với database/runtime guarantee.
- Quan sát failure bằng evidence thay vì chỉ `true/false`.
- Hiểu trade-off của Matching policy, exception queue.
- Biết khi nào solution hiện tại là đủ và khi nào cần nâng cấp production.

## 4. Branch evolution

```text
feat/payment-reconciliation/baseline
   ↓
feat/payment-reconciliation/invariant-safe
   ↓
feat/payment-reconciliation/final
```

### Baseline

Implementation cố tình đơn giản để thấy failure surface.

### Invariant-safe

Bổ sung rule/constraint/state transition tối thiểu để bảo vệ invariant.

### Final executable

Có UI runner, structured evidence, test, config/env, database note và production checklist.

## 5. Runtime flow

```mermaid
flowchart LR
    U[Người dùng] --> V[Blade Lab UI]
    V --> J[Shared JavaScript Runner]
    J --> C[IntermediateLabController]
    C --> L[PaymentReconciliationLab]
    L --> S[State / DB / Policy]
    S --> E[Evidence + Metrics]
    E --> V
```

## 6. UML

```mermaid
classDiagram
    class ExecutableLab {
      +key() string
      +controls() array
      +run(input) array
      +reset() array
    }
    class AbstractIntermediateLab
    class PaymentReconciliationLab
    ExecutableLab <|.. AbstractIntermediateLab
    AbstractIntermediateLab <|-- PaymentReconciliationLab
```

## 7. Sequence diagram

```mermaid
sequenceDiagram
    actor User
    participant UI as Lab UI
    participant Controller
    participant Lab as PaymentReconciliationLab
    participant Store as State/Database
    User->>UI: Chọn scenario + Run
    UI->>Controller: POST input
    Controller->>Lab: run(input)
    Lab->>Store: đọc/ghi state nếu cần
    Store-->>Lab: state/evidence
    Lab-->>Controller: outcome + metrics + evidence
    Controller-->>UI: JSON
    UI-->>User: bảng evidence
```

## 8. Database

Có relational state minh họa qua migration `database/migrations/2026_08_23_180027_create_lab_payment_reconciliation_table.php` và table `lab_payment_reconciliation`.

Chi tiết tại `database.md`.

## 9. Config & ENV

- `config/lab-payment-reconciliation.php`
- `LAB_PAYMENT_RECONCILIATION_ENABLED`
- `LAB_PAYMENT_RECONCILIATION_DEMO_MODE`
- `LAB_PAYMENT_RECONCILIATION_TTL_SECONDS`

Secret thật không được đưa xuống Blade/JS.

## 10. Test strategy

- Contract test: response luôn có `outcome`, `metrics`, `evidence`.
- Invariant test: happy path và failure path phải cho kết quả khác nhau.
- Database feature: thêm integration test cho unique/lock/version constraint khi runtime có PostgreSQL.
- UI: route render được và JS chỉ orchestration, không giữ business invariant.

## 11. Trade-off

Solution trong lab ưu tiên khả năng quan sát và tính deterministic. Production có thể cần PostgreSQL lock/constraint, Redis, queue worker, object storage hoặc provider thật. Không nên biến simulator thành source of truth production.

## 12. Khi nào chưa cần nâng cấp

Nếu traffic thấp, không có concurrent actor và failure không gây side effect đáng kể, baseline đơn giản có thể đủ. Chỉ thêm mechanism khi pressure tồn tại và có evidence chứng minh.

## 13. Câu hỏi training

1. Failure nào có thể xảy ra giữa check và write?
2. Invariant nào application code không thể tự bảo vệ dưới concurrency?
3. Retry có thể lặp side effect nào?
4. Evidence nào giúp debug production nhanh nhất?
5. Nếu tăng 100× traffic, boundary nào vỡ trước?
