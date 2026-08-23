# Phase 4 — Security rotation

## Requirement mới

User muốn xem thiết bị, logout một thiết bị hoặc revoke tất cả session khác.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Revoke session phải có scope user/device rõ và không vô tình logout session hiện tại khi policy không yêu cầu.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
