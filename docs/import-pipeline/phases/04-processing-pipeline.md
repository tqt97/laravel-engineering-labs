# Phase 4 — processing-pipeline

## Requirement / Pressure

Các processing step độc lập và có thứ tự.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/import-pipeline/parser-strategy..feat/import-pipeline/processing-pipeline
```
