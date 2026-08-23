# Checklist kết hợp nhiều capability

## Trước khi nối hai module

- Xác định producer/consumer và source of truth.
- Chọn sync application contract hay async event dựa trên consistency requirement, không dựa trên sở thích pattern.
- Xác định business identity/dedupe key và schema version.
- Nếu cùng transaction boundary, constraint phải bảo vệ invariant cuối cùng.
- Nếu khác boundary, thiết kế retry + idempotency + reconciliation trước khi viết queue job.

## Khi dùng event/outbox

```text
DB transaction
├── mutate aggregate
└── append outbox
        ↓ commit
publisher
        ↓ at-least-once
consumer
├── dedupe
├── apply state/projection
└── record evidence
```

Không đồng nhất `outbox published` với `external side effect succeeded`.

## Khi dùng read model

Read model được phép denormalize và eventual consistency. UI phải biết state `pending/stale/reconciling` khi business cần; không âm thầm coi projection là source of truth.

## Khi failure xảy ra

Luôn trả lời được: commit nào đã xảy ra, side effect nào đã xảy ra, retry sẽ dùng identity nào, compensation/reconciliation ở đâu, operator nhìn evidence nào.
