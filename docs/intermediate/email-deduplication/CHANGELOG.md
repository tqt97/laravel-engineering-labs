# Changelog — Gửi email tránh duplicate

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Delivery key, idempotency, outbox.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Queue retry sau timeout có thể gửi cùng email nhiều lần.
