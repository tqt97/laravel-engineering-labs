# Phase 1 — Hard delete baseline

## Requirement mới

Giữ dữ liệu mãi gây compliance/storage cost; hard delete ngay làm mất audit hoặc recovery window.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Chỉ record vượt retention window và không có legal hold mới được purge.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
