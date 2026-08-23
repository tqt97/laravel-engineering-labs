# Phase 2 — Cursor pagination

## Requirement mới

OFFSET lớn chậm và dữ liệu thay đổi làm duplicate/missing item giữa các page.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Pagination phải có ordering deterministic; cursor không được dựa trên cột không ổn định.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
