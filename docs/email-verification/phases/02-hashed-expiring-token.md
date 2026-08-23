# Phase 2 — Hashed expiring token

## Requirement mới

Token plaintext, không expiry hoặc resend vô hạn làm yếu security và UX.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Token chỉ dùng một lần, có expiry, lưu hash và resend bị throttle.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
