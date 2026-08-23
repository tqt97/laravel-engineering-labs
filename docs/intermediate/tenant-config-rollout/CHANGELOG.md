# Changelog — Config rollout theo tenant

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Versioned config, deterministic rollout.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Thay config cho tất cả tenant cùng lúc tăng blast radius.
