# Changelog — Unread counter nhiều thiết bị

## Final
- Hoàn thiện executable lab, UI evidence, test, config/env và run guide.
- Ghi rõ invariant, storage decision và production trade-off.

## Invariant phase
- Thêm mechanism bảo vệ: Materialized counter, reconciliation.
- Bổ sung database/runtime note cho failure chính.

## Baseline
- Tạo implementation tối thiểu để quan sát pressure: Counter materialized có thể lệch khi nhiều device mark-read đồng thời.
