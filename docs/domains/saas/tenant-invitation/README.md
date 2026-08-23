# Tenant Invitation

> **Domain:** Saas · **Mức độ:** Level 1 · **Phase:** `final` · **Lab key:** `tenant-invitation`

## Bài toán thực tế

Mời user vào workspace bằng token. Đây là tình huống có thể xuất hiện trong sản phẩm Saas khi requirement bắt đầu vượt khỏi CRUD đơn giản.

## Invariant phải giữ

**Token single-use, có expiry và gắn tenant/email.** Invariant phải được bảo vệ ở boundary phù hợp: database constraint/transaction khi là dữ liệu bền vững; idempotency/version/lease khi có retry hoặc concurrency; policy khi là authorization/business decision.

## Failure cần quan sát

Baseline cố tình đơn giản để team trả lời: khi hai request chạy đồng thời, retry xảy ra, event đến trễ hoặc worker chết giữa chừng thì state nào có thể sai? Evidence phải chứa business key, state/version và correlation context thay vì chỉ `success=false`.

## Thiết kế final

- **Cơ chế:** hashed token + scoped invitation state.
- Controller/route chỉ là transport; invariant nằm trong domain/application/database boundary.
- Queue được xem là at-least-once; consumer có side effect phải có dedupe/idempotency identity.
- External HTTP không nằm trong DB transaction dài.
- Money nếu có dùng integer minor units, không dùng binary float.

## Branch evolution

```text
feat/domain-saas/tenant-invitation/baseline
        ↓
feat/domain-saas/tenant-invitation/invariant-safe
        ↓
feat/domain-saas/tenant-invitation/final
```

## Runtime flow

```mermaid
flowchart LR
 U[User / Event] --> R[Laravel Route / Lab Portal]
 R --> L[Tenant Invitation Lab]
 L --> P[hashed token + scoped invitation state]
 P --> B[(DB / Cache / Queue / External Boundary)]
 B --> E[Evidence + State]
 E --> U
```

## UML

```mermaid
classDiagram
 class ExecutableLab
 class AbstractRoadmapLab
 class TenantInvitationLab
 ExecutableLab <|.. AbstractRoadmapLab
 AbstractRoadmapLab <|-- TenantInvitationLab
```

## Database decision

Final phase sở hữu relational table `lab_domain_tenant_invitation` với business key unique, state/version và index phục vụ state scan.

Xem `database.md` để biết ownership, constraint/index, transaction boundary, fixture và lệnh seed.

## Cách chạy

```bash
git checkout feat/domain-saas/tenant-invitation/final
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/intermediate/tenant-invitation` hoặc tìm `Tenant Invitation` trên Lab Portal.

## Cách review bằng Git

```bash
git diff feat/domain-saas/tenant-invitation/baseline..feat/domain-saas/tenant-invitation/invariant-safe -- app config database tests resources
git diff feat/domain-saas/tenant-invitation/invariant-safe..feat/domain-saas/tenant-invitation/final -- app config database tests resources docs
```

## Checklist production

- Xác định business key/idempotency key trước khi retry.
- Đặt uniqueness/concurrency invariant vào DB khi DB là source of truth.
- Không gọi network trong transaction dài.
- Index phải bám query thật; dùng `EXPLAIN (ANALYZE, BUFFERS)` khi có PostgreSQL runtime.
- Log có correlation ID và không chứa secret/PII nhạy cảm.
- Có failure path, reset/reconciliation hoặc compensation phù hợp.

## Câu hỏi training

1. CRUD baseline bắt đầu sai ở pressure nào?
2. Invariant nên thuộc application, database hay external boundary?
3. Retry/concurrency có tạo duplicate side effect không?
4. Evidence nào chứng minh giải pháp final thực sự giữ invariant?
5. Khi nào thiết kế này là over-engineering?


## Kết hợp trong product journey

Bài này không nên học cô lập. Sau khi hiểu invariant riêng, đọc [`../integration-guide.md`](../integration-guide.md) để biết output/state của `tenant-invitation` kết hợp với các capability khác trong domain như thế nào, boundary nào nên synchronous, boundary nào nên event/outbox và failure nào cần reconciliation. Xem thêm [`../architecture.md`](../architecture.md) và [`../training-guide.md`](../training-guide.md).
