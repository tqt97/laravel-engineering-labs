# Changelog — Upload file lớn resumable

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Chunking, checksum, resume, cleanup.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Network rớt giữa upload làm user phải gửi lại toàn bộ file.
