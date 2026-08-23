# Phase 1 — Autosave baseline

## Requirement mới

Hai tab autosave cùng form có thể ghi đè dữ liệu mới bằng payload cũ.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Update chỉ thành công khi version client dựa trên vẫn là version hiện tại.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
