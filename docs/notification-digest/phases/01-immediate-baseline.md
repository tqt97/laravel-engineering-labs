# Phase 1 — Immediate baseline

## Requirement mới

Gửi từng email cho mọi event gây spam; digest phải gom đúng window và không gửi trùng.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Một item thuộc tối đa một digest delivery cho cùng policy/window.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
