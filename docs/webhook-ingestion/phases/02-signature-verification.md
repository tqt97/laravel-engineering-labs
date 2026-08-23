# Phase 2 — Signature verification

## Requirement mới

Webhook có thể duplicate, forged, out-of-order và provider retry bất kỳ lúc nào.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Một provider event chỉ tạo side effect business một lần; signature phải được verify trước processing.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
