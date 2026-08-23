# Phase 3 — Idempotent charge

## Requirement mới

Recurring billing có retry, card fail, grace period và duplicate scheduler execution.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Một billing period chỉ được charge thành công tối đa một lần; state transition phải monotonic theo renewal attempt.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
