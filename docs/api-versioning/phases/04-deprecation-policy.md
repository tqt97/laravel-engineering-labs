# Phase 4 — Deprecation policy

## Requirement mới

Thay response shape trực tiếp làm mobile/client cũ hỏng.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Contract v1 đã publish không được âm thầm đổi semantic; v2 có adapter/mapping rõ.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
