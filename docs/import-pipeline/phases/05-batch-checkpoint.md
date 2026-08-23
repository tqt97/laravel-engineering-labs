# Phase 5 — batch-checkpoint

## Requirement / Pressure

File lớn cần chunk, resume và failure isolation.

## Trước khi xem solution

1. Xác định state owner.
2. Viết invariant/failure cần bảo vệ.
3. Đề xuất solution nhỏ nhất.
4. Sau đó mới dùng `git diff` để so với branch này.

## Diff

```bash
git diff feat/import-pipeline/processing-pipeline..feat/import-pipeline/batch-checkpoint
```
