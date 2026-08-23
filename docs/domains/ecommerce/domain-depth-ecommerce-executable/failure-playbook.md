# Failure Playbook

1. **DB committed, HTTP timeout**: tra `command_key`; trả canonical state.
2. **Outbox duplicate**: kiểm `event_id`/`last_event_id`; không apply projection lần hai.
3. **Projection gap**: giữ event ở retry/dead-letter path; không bỏ qua gap âm thầm.
4. **Provider timeout**: persist `unknown`; chạy reconciliation bằng idempotency key.
5. **Worker crash**: queue có thể redeliver; consumer phải an toàn với at-least-once.

Evidence tối thiểu khi debug: `correlation_id`, `business_key`, `command_key`, `event_id`, aggregate version, projection version, external idempotency key và provider reference.
