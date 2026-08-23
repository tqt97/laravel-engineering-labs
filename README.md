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


## Chạy branch hiện tại

```bash
git checkout feat/scheduler-coordination/without-overlap
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/scheduler-coordination`
- Docs: `docs/scheduler-coordination/README.md`
- Implementation: `docs/scheduler-coordination/implementation-guide.md`
- Database: `docs/scheduler-coordination/database.md`
- Deployment: `docs/scheduler-coordination/deployment-guide.md`
- Review: `docs/scheduler-coordination/review-checklist.md`
