# Phase 4 — Template Method

## Requirement

Chuẩn hóa lifecycle prepare → render → finalize mà vẫn cho từng format tùy biến.

## Context

Bài toán: **Xuất báo cáo CSV / Excel / PDF**.

Invariant xuyên suốt:

> Cùng một ReportData phải giữ nguyên ý nghĩa dữ liệu dù được render sang CSV, Excel hay PDF.

## Pressure

Requirement mới làm responsibility của phase trước bắt đầu thay đổi theo nhiều hướng. Cần cô lập đúng axis of change mà không phá contract đã học.

## Design decision

Phase này chọn **Template Method**. Không coi đây là “upgrade bắt buộc”; nó chỉ hợp lý khi pressure mô tả ở trên tồn tại.

## Flow

```mermaid
flowchart LR
    A[Input / Requirement] --> B[Template Method]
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
