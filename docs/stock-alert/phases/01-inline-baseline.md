# Phase 1 — Inline baseline

## Requirement mới

Mỗi lần stock thay đổi dưới threshold đều gửi alert làm spam hàng loạt.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Một threshold crossing chỉ tạo một alert cho đến khi stock recovery rồi crossing lại.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
