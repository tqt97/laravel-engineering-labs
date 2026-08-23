# Phase 3 — Content-addressed storage

## Requirement mới

User upload cùng file nhiều lần làm tốn storage và cleanup khó đúng.

## Pressure

Phase này cô lập thêm một phần responsibility hoặc failure boundary.

## Invariant

Một content hash đại diện một blob vật lý; xóa reference cuối mới được xóa blob.

## Điểm cần review

- Diff có tập trung vào một quyết định không?
- Test có chứng minh invariant không?
- Có abstraction nào chưa có pressure thực tế không?
