# Changelog — Search indexing async

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Outbox, eventual consistency, reindex.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: DB commit xong nhưng search index chưa cập nhật.
