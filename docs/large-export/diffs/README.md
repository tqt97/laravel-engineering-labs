# Patch artifacts — Export dữ liệu dung lượng lớn

Các file `.diff` được generate trực tiếp bằng `git diff` giữa hai branch liên tiếp.

- `01-all-baseline-to-generator-stream.diff`: `feat/large-export/all-baseline` → `feat/large-export/generator-stream`
- `02-generator-stream-to-chunking.diff`: `feat/large-export/generator-stream` → `feat/large-export/chunking`
- `03-chunking-to-queued-parts.diff`: `feat/large-export/chunking` → `feat/large-export/queued-parts`
