# Phase 3 — Atomic allocation

## Requirement mới

COUNT(*) + 1 hoặc max(id)+1 tạo duplicate dưới concurrency.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Sequence allocation phải atomic; format hiển thị không được quyết định uniqueness.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
