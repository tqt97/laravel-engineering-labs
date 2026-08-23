# Phase 2 — Money Value Object

## Requirement mới

Float, rounding và currency mismatch tạo sai số tiền khó phát hiện.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Tiền luôn có currency rõ ràng và được lưu/tính bằng integer minor units; phép cộng khác currency phải bị từ chối.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
