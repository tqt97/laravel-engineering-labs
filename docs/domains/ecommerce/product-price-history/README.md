# Product Price History

> **Domain:** Ecommerce · **Mức độ:** Level 1 · **Phase:** `final` · **Lab key:** `product-price-history`

## Bài toán thực tế

Lưu lịch sử thay đổi giá để hiển thị và audit đúng. Đây là tình huống có thể xuất hiện trong sản phẩm Ecommerce khi requirement bắt đầu vượt khỏi CRUD đơn giản.

## Invariant phải giữ

**Khoảng hiệu lực giá không được mơ hồ cho cùng SKU.** Invariant phải được bảo vệ ở boundary phù hợp: database constraint/transaction khi là dữ liệu bền vững; idempotency/version/lease khi có retry hoặc concurrency; policy khi là authorization/business decision.

## Failure cần quan sát

Baseline cố tình đơn giản để team trả lời: khi hai request chạy đồng thời, retry xảy ra, event đến trễ hoặc worker chết giữa chừng thì state nào có thể sai? Evidence phải chứa business key, state/version và correlation context thay vì chỉ `success=false`.

## Thiết kế final

- **Cơ chế:** effective-dated rows + immutable history.
- Controller/route chỉ là transport; invariant nằm trong domain/application/database boundary.
- Queue được xem là at-least-once; consumer có side effect phải có dedupe/idempotency identity.
- External HTTP không nằm trong DB transaction dài.
- Money nếu có dùng integer minor units, không dùng binary float.

## Branch evolution

```text
feat/domain-ecommerce/product-price-history/baseline
        ↓
feat/domain-ecommerce/product-price-history/invariant-safe
        ↓
feat/domain-ecommerce/product-price-history/final
```

## Runtime flow

```mermaid
flowchart LR
 U[User / Event] --> R[Laravel Route / Lab Portal]
 R --> L[Product Price History Lab]
 L --> P[effective-dated rows + immutable history]
 P --> B[(DB / Cache / Queue / External Boundary)]
 B --> E[Evidence + State]
 E --> U
```

## UML

```mermaid
classDiagram
 class ExecutableLab
 class AbstractRoadmapLab
 class ProductPriceHistoryLab
 ExecutableLab <|.. AbstractRoadmapLab
 AbstractRoadmapLab <|-- ProductPriceHistoryLab
```

## Database decision

Final phase sở hữu relational table `lab_domain_product_price_history` với business key unique, state/version và index phục vụ state scan.

Xem `database.md` để biết ownership, constraint/index, transaction boundary, fixture và lệnh seed.

## Cách chạy

```bash
git checkout feat/domain-ecommerce/product-price-history/final
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/intermediate/product-price-history` hoặc tìm `Product Price History` trên Lab Portal.

## Cách review bằng Git

```bash
git diff feat/domain-ecommerce/product-price-history/baseline..feat/domain-ecommerce/product-price-history/invariant-safe -- app config database tests resources
git diff feat/domain-ecommerce/product-price-history/invariant-safe..feat/domain-ecommerce/product-price-history/final -- app config database tests resources docs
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

Bài này không nên học cô lập. Sau khi hiểu invariant riêng, đọc [`../integration-guide.md`](../integration-guide.md) để biết output/state của `product-price-history` kết hợp với các capability khác trong domain như thế nào, boundary nào nên synchronous, boundary nào nên event/outbox và failure nào cần reconciliation. Xem thêm [`../architecture.md`](../architecture.md) và [`../training-guide.md`](../training-guide.md).
