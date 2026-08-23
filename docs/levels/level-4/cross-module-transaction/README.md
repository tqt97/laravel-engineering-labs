# Cross-module transaction

> **Level 4** · `cross-module-transaction`

## Bài toán

modular monolith vẫn cần atomicity

## Vì sao bài này đáng học

Đây là case thường gặp trong Laravel production. Mục tiêu không phải học thuộc pattern mà xác định **pressure → invariant → failure → evidence → design decision**.

## Trọng tâm kỹ thuật

module API, transaction ownership

## Invariant

- module API, transaction ownership.
- Failure phải có evidence quan sát được, không chỉ trả về boolean chung chung.
- Side effect/retry/concurrency phải có boundary rõ nếu bài toán có liên quan.

## Branch evolution

```text
feat/cross-module-transaction/baseline
        ↓
feat/cross-module-transaction/invariant-safe
        ↓
feat/cross-module-transaction/final
```

## Runtime flow

```mermaid
flowchart LR
    U[User / Trigger] --> R[Laravel Route / Lab Runner]
    R --> A[CrossModuleTransactionLab]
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
    class CrossModuleTransactionLab
    ExecutableLab <|.. AbstractRoadmapLab
    AbstractRoadmapLab <|-- CrossModuleTransactionLab
```

## Sequence

```mermaid
sequenceDiagram
    actor User
    participant Portal
    participant Lab as CrossModuleTransactionLab
    participant Boundary as DB/Cache/API
    User->>Portal: Run scenario
    Portal->>Lab: run(input)
    Lab->>Boundary: apply mechanism
    Boundary-->>Lab: state/result
    Lab-->>Portal: metrics + evidence
    Portal-->>User: visualize invariant/failure
```

## Database decision

Final phase có feature-owned relational schema, unique/index và fixture để minh họa state/invariant.

Xem [`database.md`](database.md).

## Cách chạy

```bash
git checkout feat/cross-module-transaction/final
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/intermediate/cross-module-transaction`.

## Cách học bằng diff

```bash
git diff feat/cross-module-transaction/baseline..feat/cross-module-transaction/invariant-safe -- app config database tests resources
git diff feat/cross-module-transaction/invariant-safe..feat/cross-module-transaction/final -- app config database tests resources docs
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
