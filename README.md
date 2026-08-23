# Scheduler Coordination & Distributed Lock

> **Curriculum:** `scheduler-coordination` · **Phase:** `Lease recovery` · **Branch:** `feat/scheduler-coordination/failure-recovery`

README này chỉ mô tả bài toán **Scheduler Coordination & Distributed Lock**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Nhiều scheduler instance chạy cùng command gây gửi mail, billing hoặc cleanup trùng.

## Invariant

> Tại một thời điểm chỉ một owner giữ lease cho cùng scheduled operation.

## Pattern/mechanism

**Lock, Lease, Singleton Job**

## Điều hướng

- Phase trước: `feat/scheduler-coordination/distributed-lease`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/scheduler-coordination/README.md`](docs/scheduler-coordination/README.md).
- Changelog: [`docs/scheduler-coordination/CHANGELOG.md`](docs/scheduler-coordination/CHANGELOG.md).
- Database: [`docs/scheduler-coordination/database.md`](docs/scheduler-coordination/database.md)

## Diff

```bash
git diff feat/scheduler-coordination/distributed-lease..feat/scheduler-coordination/failure-recovery -- app tests database
```

## Test

```bash
php artisan test --filter=SchedulerCoordination
```

## Ví dụ domain ở final phase

- `Lease`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/SchedulerCoordination/LeaseTest.php`.
