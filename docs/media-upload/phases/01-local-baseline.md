# Phase 1 — Local baseline

## Requirement

Upload trực tiếp vào local storage.

## Context

Bài toán: **Upload & xử lý ảnh / file**.

Invariant xuyên suốt:

> File chỉ được publish sau khi validation và processing bắt buộc hoàn tất; metadata phải tương ứng đúng object đã lưu.

## Pressure

Controller vừa validate, resize, chọn storage, gọi cloud API và ghi metadata nên rất khó retry hoặc thay storage.

## Design decision

Phase này chọn **Local baseline**. Không coi đây là “upgrade bắt buộc”; nó chỉ hợp lý khi pressure mô tả ở trên tồn tại.

## Flow

```mermaid
flowchart LR
    A[Input / Requirement] --> B[Local baseline]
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
