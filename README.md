# Scheduler Coordination & Distributed Lock

> **Curriculum:** `scheduler-coordination` · **Phase:** `Without overlap` · **Branch:** `feat/scheduler-coordination/without-overlap`

README này chỉ mô tả bài toán **Scheduler Coordination & Distributed Lock**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Nhiều scheduler instance chạy cùng command gây gửi mail, billing hoặc cleanup trùng.

## Invariant

> Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.

## Pattern/mechanism

**Lock, Lease, Singleton Job**

## Điều hướng

- Phase trước: `feat/scheduler-coordination/single-node-baseline`.
- Phase tiếp theo: `feat/scheduler-coordination/distributed-lease`.

## Tài liệu

- Full feature guide: [`docs/scheduler-coordination/README.md`](docs/scheduler-coordination/README.md).
- Changelog: [`docs/scheduler-coordination/CHANGELOG.md`](docs/scheduler-coordination/CHANGELOG.md).

## Diff

```bash
git diff feat/scheduler-coordination/single-node-baseline..feat/scheduler-coordination/without-overlap -- app tests database
```

## Test

```bash
php artisan test --filter=SchedulerCoordination
```
