# Phase 3 — Composite constraint

## Requirement mới

Thiếu tenant_id ở một query có thể lộ dữ liệu tenant khác.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Mọi business row thuộc đúng một tenant và business unique key phải scoped theo tenant.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
