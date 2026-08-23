# Phase 1 — Cart baseline

## Requirement

Cộng subtotal trực tiếp.

## Context

Bài toán: **Giỏ hàng**.

Invariant xuyên suốt:

> Tổng tiền bằng tổng line item sau rule hợp lệ; cart đã checked-out không được mutate. Tiền dùng integer minor units.

## Pressure

Giá, discount và trạng thái cart bị thay đổi ở nhiều nơi gây lệch tổng và double checkout.

## Design decision

Phase này chọn **Cart baseline**. Không coi đây là “upgrade bắt buộc”; nó chỉ hợp lý khi pressure mô tả ở trên tồn tại.

## Flow

```mermaid
flowchart LR
    A[Input / Requirement] --> B[Cart baseline]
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
