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


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/scheduler-coordination`.

- Controller: `app/Http/Controllers/Labs/SchedulerCoordinationDemoController.php`
- View: `resources/views/scheduler-coordination/index.blade.php`
- CSS: `resources/css/features/scheduler-coordination.css`
- JavaScript: `resources/js/features/scheduler-coordination.js`
- Config: `config/scheduler-coordination.php`
- ENV prefix: `LAB_SCHEDULER_COORDINATION_*`
- Database: `docs/scheduler-coordination/database.md`
- Hướng dẫn triển khai: `docs/scheduler-coordination/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/scheduler-coordination/failure-recovery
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
