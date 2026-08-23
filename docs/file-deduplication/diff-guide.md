# Diff guide — File Deduplication & Content Addressing

- `01-upload-baseline-to-content-hash.diff`: `feat/file-deduplication/upload-baseline` → `feat/file-deduplication/content-hash`.
- `02-content-hash-to-content-addressed-storage.diff`: `feat/file-deduplication/content-hash` → `feat/file-deduplication/content-addressed-storage`.
- `03-content-addressed-storage-to-reference-counting.diff`: `feat/file-deduplication/content-addressed-storage` → `feat/file-deduplication/reference-counting`.

## Cách tự xem

```bash
git diff feat/file-deduplication/upload-baseline..feat/file-deduplication/content-hash -- app tests database
```
