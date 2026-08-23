# Phase 4 — Transaction Boundary

## Requirement

Chốt local atomicity + explicit external side effects.

## Context

Bài toán: **Shopping Cart Checkout**.

Invariant xuyên suốt:

> Một checkout chỉ tạo một order; tổng order phải dựa trên cart snapshot đã xác nhận.

## Pressure

Requirement mới làm responsibility của phase trước bắt đầu thay đổi theo nhiều hướng. Cần cô lập đúng axis of change mà không phá contract đã học.

## Design decision

Phase này chọn **Transaction Boundary**. Không coi đây là “upgrade bắt buộc”; nó chỉ hợp lý khi pressure mô tả ở trên tồn tại.

## Flow

```mermaid
flowchart LR
    A[Input / Requirement] --> B[Transaction Boundary]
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
