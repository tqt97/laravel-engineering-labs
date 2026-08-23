# Phase 3 — Delivery outbox

## Requirement mới

Gọi webhook client trong transaction làm request chậm và mất event khi endpoint lỗi.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Mỗi delivery có identity, payload immutable, signature reproducible và retry bounded.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
