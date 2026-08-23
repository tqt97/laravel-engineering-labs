# Patch artifacts — media-upload

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-local-baseline-to-storage-strategy.diff`: `feat/media-upload/local-baseline` → `feat/media-upload/storage-strategy`
- `02-storage-strategy-to-processing-pipeline.diff`: `feat/media-upload/storage-strategy` → `feat/media-upload/processing-pipeline`
- `03-processing-pipeline-to-cloud-adapter.diff`: `feat/media-upload/processing-pipeline` → `feat/media-upload/cloud-adapter`
