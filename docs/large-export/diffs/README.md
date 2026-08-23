# Patch artifacts — large-export

Patch chỉ chứa thay đổi **code + test** (`app/`, `tests/`) giữa hai branch liên tiếp để tránh self-reference từ chính file tài liệu.

- `01-all-baseline-to-generator-stream.diff`: `feat/large-export/all-baseline` → `feat/large-export/generator-stream`
- `02-generator-stream-to-chunking.diff`: `feat/large-export/generator-stream` → `feat/large-export/chunking`
- `03-chunking-to-queued-parts.diff`: `feat/large-export/chunking` → `feat/large-export/queued-parts`
