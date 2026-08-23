# Optimistic vs pessimistic

> **Level 3** · `optimistic-vs-pessimistic`

## Bài toán

contention thay đổi theo workload

## Vì sao bài này đáng học

Đây là case thường gặp trong Laravel production. Mục tiêu không phải học thuộc pattern mà xác định **pressure → invariant → failure → evidence → design decision**.

## Trọng tâm kỹ thuật

versioning, lock trade-off

## Invariant

- versioning, lock trade-off.
- Failure phải có evidence quan sát được, không chỉ trả về boolean chung chung.
- Side effect/retry/concurrency phải có boundary rõ nếu bài toán có liên quan.

## Branch evolution

```text
feat/optimistic-vs-pessimistic/baseline
        ↓
feat/optimistic-vs-pessimistic/invariant-safe
        ↓
feat/optimistic-vs-pessimistic/final
```

## Runtime flow

```mermaid
flowchart LR
    U[User / Trigger] --> R[Laravel Route / Lab Runner]
    R --> A[OptimisticVsPessimisticLab]
    A --> P[Policy / Mechanism]
    P --> S[(State / External Boundary)]
    S --> E[Evidence]
    E --> U
```

## UML

```mermaid
classDiagram
    class ExecutableLab
    class AbstractRoadmapLab
    class OptimisticVsPessimisticLab
    ExecutableLab <|.. AbstractRoadmapLab
    AbstractRoadmapLab <|-- OptimisticVsPessimisticLab
```

## Sequence

```mermaid
sequenceDiagram
    actor User
    participant Portal
    participant Lab as OptimisticVsPessimisticLab
    participant Boundary as DB/Cache/API
    User->>Portal: Run scenario
    Portal->>Lab: run(input)
    Lab->>Boundary: apply mechanism
    Boundary-->>Lab: state/result
    Lab-->>Portal: metrics + evidence
    Portal-->>User: visualize invariant/failure
```

## Database decision

Feature này không sở hữu relational state trong core demo. Trạng thái nếu có thuộc cache/external policy; không tạo table chỉ để thỏa checklist.

Xem [`database.md`](database.md).

## Cách chạy

```bash
git checkout feat/optimistic-vs-pessimistic/final
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/intermediate/optimistic-vs-pessimistic`.

## Cách học bằng diff

```bash
git diff feat/optimistic-vs-pessimistic/baseline..feat/optimistic-vs-pessimistic/invariant-safe -- app config database tests resources
git diff feat/optimistic-vs-pessimistic/invariant-safe..feat/optimistic-vs-pessimistic/final -- app config database tests resources docs
```

## Lưu ý triển khai production

- Không copy simulator trực tiếp vào production; giữ invariant và boundary, thay adapter/state store bằng implementation thật.
- Dùng integer minor units cho money, unique/constraint cho invariant DB, bounded retry cho async/external side effect.
- Log phải có correlation/business key và evidence đủ debug.
- Benchmark/EXPLAIN/lock evidence trước khi tối ưu bằng cảm tính.

## Câu hỏi training

1. Baseline sai khi requirement/failure nào xuất hiện?
2. Invariant nào nên được database bảo vệ?
3. Nếu retry hoặc chạy concurrent thì side effect có lặp không?
4. Khi nào giải pháp hiện tại trở thành over-engineering?
