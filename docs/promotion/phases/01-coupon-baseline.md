# Phase 1 — Coupon baseline

## Requirement

Một coupon được hard-code.

## Context

Bài toán: **Coupon / Promotion**.

Invariant xuyên suốt:

> Promotion không bao giờ làm tổng tiền âm; rule eligibility và calculation phải deterministic với cùng input.

## Pressure

Coupon, VIP, campaign và exclusion chồng chéo khiến thứ tự if/else thay đổi kết quả.

## Design decision

Phase này chọn **Coupon baseline**. Không coi đây là “upgrade bắt buộc”; nó chỉ hợp lý khi pressure mô tả ở trên tồn tại.

## Flow

```mermaid
flowchart LR
    A[Input / Requirement] --> B[Coupon baseline]
    B --> C[Invariant check]
    C --> D[Canonical result]
    C -->|violation| E[Explicit failure]
```

## Điều cần nhìn trong diff

- Responsibility nào được di chuyển?
- Conditional/coupling nào giảm đi?
- Contract nào trở nên ổn định hơn?
- Test mới đang chứng minh invariant nào?

## Trade-off

Thêm cấu trúc chỉ đáng giá nếu nó làm thay đổi tương lai cục bộ hơn, testable hơn hoặc failure rõ hơn. Nếu không, giữ phase trước sẽ đơn giản hơn.

## Training checkpoint

Hãy yêu cầu người học dự đoán branch tiếp theo trước khi checkout. Câu trả lời đúng không phải tên pattern; phải mô tả được pressure cần giải quyết.
