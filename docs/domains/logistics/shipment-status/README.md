# Shipment Status Timeline

> **Domain:** Logistics · **Mức độ:** Level 1 · **Phase:** `final` · **Lab key:** `shipment-status`

## Bài toán thực tế

Theo dõi trạng thái giao hàng từ nhiều carrier. Đây là tình huống có thể xuất hiện trong sản phẩm Logistics khi requirement bắt đầu vượt khỏi CRUD đơn giản.

## Invariant phải giữ

**State không lùi vô lý và raw carrier event vẫn được giữ.** Invariant phải được bảo vệ ở boundary phù hợp: database constraint/transaction khi là dữ liệu bền vững; idempotency/version/lease khi có retry hoặc concurrency; policy khi là authorization/business decision.

## Failure cần quan sát

Baseline cố tình đơn giản để team trả lời: khi hai request chạy đồng thời, retry xảy ra, event đến trễ hoặc worker chết giữa chừng thì state nào có thể sai? Evidence phải chứa business key, state/version và correlation context thay vì chỉ `success=false`.

## Thiết kế final

- **Cơ chế:** adapter mapping + canonical state timeline.
- Controller/route chỉ là transport; invariant nằm trong domain/application/database boundary.
- Queue được xem là at-least-once; consumer có side effect phải có dedupe/idempotency identity.
- External HTTP không nằm trong DB transaction dài.
- Money nếu có dùng integer minor units, không dùng binary float.

## Branch evolution

```text
feat/domain-logistics/shipment-status/baseline
        ↓
feat/domain-logistics/shipment-status/invariant-safe
        ↓
feat/domain-logistics/shipment-status/final
```

## Runtime flow

```mermaid
flowchart LR
 U[User / Event] --> R[Laravel Route / Lab Portal]
 R --> L[Shipment Status Timeline Lab]
 L --> P[adapter mapping + canonical state timeline]
 P --> B[(DB / Cache / Queue / External Boundary)]
 B --> E[Evidence + State]
 E --> U
```

## UML

```mermaid
classDiagram
 class ExecutableLab
 class AbstractRoadmapLab
 class ShipmentStatusLab
 ExecutableLab <|.. AbstractRoadmapLab
 AbstractRoadmapLab <|-- ShipmentStatusLab
```

## Database decision

Final phase sở hữu relational table `lab_domain_shipment_status` với business key unique, state/version và index phục vụ state scan.

Xem `database.md` để biết ownership, constraint/index, transaction boundary, fixture và lệnh seed.

## Cách chạy

```bash
git checkout feat/domain-logistics/shipment-status/final
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/intermediate/shipment-status` hoặc tìm `Shipment Status Timeline` trên Lab Portal.

## Cách review bằng Git

```bash
git diff feat/domain-logistics/shipment-status/baseline..feat/domain-logistics/shipment-status/invariant-safe -- app config database tests resources
git diff feat/domain-logistics/shipment-status/invariant-safe..feat/domain-logistics/shipment-status/final -- app config database tests resources docs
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

Bài này không nên học cô lập. Sau khi hiểu invariant riêng, đọc [`../integration-guide.md`](../integration-guide.md) để biết output/state của `shipment-status` kết hợp với các capability khác trong domain như thế nào, boundary nào nên synchronous, boundary nào nên event/outbox và failure nào cần reconciliation. Xem thêm [`../architecture.md`](../architecture.md) và [`../training-guide.md`](../training-guide.md).
