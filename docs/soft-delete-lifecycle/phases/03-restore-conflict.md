# Phase 3 — Restore conflict policy

## Requirement mới

Soft delete tưởng đơn giản nhưng restore có thể đụng unique key và retention phải có lifecycle rõ.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Record active không được trùng business key; restore chỉ hợp lệ khi invariant active vẫn đúng.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
