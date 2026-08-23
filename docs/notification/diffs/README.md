# Patch manifest

Các file `.diff` là snapshot thực của từng transition branch tại thời điểm curriculum được đóng gói.

## 1. `main` → `feat/notification/slack-baseline`

- Patch: `01-slack-baseline.diff`
- Command: `git diff main..feat/notification/slack-baseline`

## 2. `feat/notification/slack-baseline` → `feat/notification/chatwork-naive`

- Patch: `02-chatwork-naive.diff`
- Command: `git diff feat/notification/slack-baseline..feat/notification/chatwork-naive`

## 3. `feat/notification/chatwork-naive` → `feat/notification/strategy`

- Patch: `03-strategy.diff`
- Command: `git diff feat/notification/chatwork-naive..feat/notification/strategy`

## 4. `feat/notification/strategy` → `feat/notification/factory`

- Patch: `04-factory.diff`
- Command: `git diff feat/notification/strategy..feat/notification/factory`

## 5. `feat/notification/factory` → `feat/notification/container`

- Patch: `05-container.diff`
- Command: `git diff feat/notification/factory..feat/notification/container`

## 6. `feat/notification/container` → `feat/notification/registry`

- Patch: `06-registry.diff`
- Command: `git diff feat/notification/container..feat/notification/registry`

## 7. `feat/notification/registry` → `feat/notification/multi-channel`

- Patch: `07-multi-channel.diff`
- Command: `git diff feat/notification/registry..feat/notification/multi-channel`

## 8. `feat/notification/multi-channel` → `feat/notification/routing`

- Patch: `08-routing.diff`
- Command: `git diff feat/notification/multi-channel..feat/notification/routing`

## 9. `feat/notification/routing` → `feat/notification/delivery-policy`

- Patch: `09-delivery-policy.diff`
- Command: `git diff feat/notification/routing..feat/notification/delivery-policy`

## 10. `feat/notification/delivery-policy` → `feat/notification/queue`

- Patch: `10-queue.diff`
- Command: `git diff feat/notification/delivery-policy..feat/notification/queue`

## 11. `feat/notification/queue` → `feat/notification/partial-failure`

- Patch: `11-partial-failure.diff`
- Command: `git diff feat/notification/queue..feat/notification/partial-failure`

## 12. `feat/notification/partial-failure` → `feat/notification/per-channel-job`

- Patch: `12-per-channel-job.diff`
- Command: `git diff feat/notification/partial-failure..feat/notification/per-channel-job`

## 13. `feat/notification/per-channel-job` → `feat/notification/idempotency`

- Patch: `13-idempotency.diff`
- Command: `git diff feat/notification/per-channel-job..feat/notification/idempotency`

## 14. `feat/notification/idempotency` → `feat/notification/observability`

- Patch: `14-observability.diff`
- Command: `git diff feat/notification/idempotency..feat/notification/observability`

## 15. `feat/notification/observability` → `feat/notification/final`

- Patch: `15-final.diff`
- Command: `git diff feat/notification/observability..feat/notification/final`

