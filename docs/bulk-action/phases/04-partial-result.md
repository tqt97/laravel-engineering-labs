# Phase 4 — Partial result

## Requirement mới

Chọn 10.000 record rồi xử lý trong một HTTP request gây timeout và khó retry.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Mỗi item có status độc lập; retry batch không được lặp side effect của item đã thành công.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
