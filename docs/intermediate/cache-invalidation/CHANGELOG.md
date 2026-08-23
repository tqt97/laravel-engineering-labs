# Changelog — Cache invalidation theo dependency

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Version keys, tags, dependency.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Product update nhưng listing cache vẫn stale.
