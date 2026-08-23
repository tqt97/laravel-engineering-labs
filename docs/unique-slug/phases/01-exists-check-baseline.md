# Phase 1 — Exists check baseline

## Requirement mới

Check slug tồn tại rồi insert vẫn race khi hai request chạy cùng lúc.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Slug active phải unique bằng database constraint; retry chỉ xử lý conflict đã được DB xác nhận.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
