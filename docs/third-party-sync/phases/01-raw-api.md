# Phase 1 — Raw API

## Requirement

Application dùng payload vendor trực tiếp.

## Context

Bài toán: **Đồng bộ dữ liệu API bên thứ ba**.

Invariant xuyên suốt:

> Domain model nội bộ không phụ thuộc field name, enum hay lỗi đặc thù của vendor.

## Pressure

Dùng response array của vendor xuyên suốt application khiến thay API version làm lan thay đổi toàn hệ thống.

## Design decision

Phase này chọn **Raw API**. Không coi đây là “upgrade bắt buộc”; nó chỉ hợp lý khi pressure mô tả ở trên tồn tại.

## Flow

```mermaid
flowchart LR
    A[Input / Requirement] --> B[Raw API]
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
