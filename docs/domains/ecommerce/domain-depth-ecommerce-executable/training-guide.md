# Training Guide

## Workshop 120 phút

- 15': dựng business story và invariant.
- 20': chạy happy path, đọc 4 table.
- 20': timeout sau commit và command retry.
- 20': duplicate event + projection dedupe.
- 20': provider timeout + reconciliation.
- 15': projection gap/version reasoning.
- 10': production trade-off và ADR.

## Câu hỏi

- Vì sao external API không nằm trong DB transaction?
- `command_key`, `event_id` và `idempotency_key` khác nhau thế nào?
- Khi provider timeout, vì sao không được coi ngay là failed?
- Projection có phải source of truth không?
- Khi nào cần DLQ/reconciliation thay vì retry tiếp?
