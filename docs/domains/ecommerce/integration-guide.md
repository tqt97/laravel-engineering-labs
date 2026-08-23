# Thương mại điện tử — Domain Depth & Integration Guide

Tài liệu này nối các lab rời thành **một sản phẩm có lifecycle**, dùng để training cách nhiều invariant phối hợp trong cùng domain. Không coi pattern là mục tiêu; bắt đầu từ business pressure, xác định source of truth và failure evidence rồi mới chọn mechanism.

## 1. Product journey

```text
Catalog → Pricing → Cart → Inventory → Checkout → Fulfillment → Return/Refund
```

**Invariant xuyên domain:** Không bán vượt tồn, giá checkout được xác nhận, tiền dùng minor units, fulfillment idempotent.

**Thứ tự học khuyến nghị:** `product-variant-stock → product-price-history → cart-price-refresh → order-split-fulfillment`.

## 2. Các capability hiện có

| Level | Capability | Lab key |
|---:|---|---|
| 1 | [Product Variant Stock](product-variant-stock/README.md) | `product-variant-stock` |
| 1 | [Product Price History](product-price-history/README.md) | `product-price-history` |
| 2 | [Cart Price Refresh](cart-price-refresh/README.md) | `cart-price-refresh` |
| 3 | [Order Split Fulfillment](order-split-fulfillment/README.md) | `order-split-fulfillment` |

## 3. Cách kết hợp code

Giữ module độc lập ở application/domain boundary. Module A không gọi trực tiếp controller của module B. Khi cần đồng bộ tức thời, gọi application contract; khi side effect có thể chậm hoặc retry, phát domain/application event qua outbox và consumer idempotent.

```mermaid
flowchart LR
 A[HTTP / Command] --> B[Application Service]
 B --> C[(Transaction + Invariant)]
 C --> O[(Outbox)]
 O --> Q[Queue]
 Q --> D[Downstream Capability]
 D --> E[(Projection / External side effect)]
 E --> V[Evidence / Reconciliation]
```

### Quy tắc transaction

- Transaction chỉ bao state cùng consistency boundary; không giữ DB transaction trong lúc gọi HTTP bên ngoài.
- Unique/check/exclusion constraint bảo vệ invariant mà race condition có thể phá.
- Queue là at-least-once: consumer có side effect phải có deterministic dedupe key.
- Tiền dùng integer minor units; snapshot giá/fee/odds đã chấp nhận không được tính lại bằng rule mới.
- Mọi async hop truyền correlation ID; evidence phải cho biết business key, version/state, attempt và outcome.

## 4. Data ownership

Mỗi capability sở hữu table của nó. Không join xuyên module như một shortcut cho business rule. Nếu cần màn hình tổng hợp, tạo read model/projection. Foreign key chỉ dùng khi hai aggregate thật sự cùng lifecycle và cùng ownership; nếu khác boundary, lưu stable identifier và reconcile bằng application contract/event.

```mermaid
flowchart TB
 C1[Capability 1 DB] -->|event/outbox| P[Read model / Projection]
 C2[Capability 2 DB] -->|event/outbox| P
 C3[Capability 3 DB] -->|event/outbox| P
 P --> UI[Portal / Dashboard]
```

## 5. Failure path phải demo

1. Happy path một request.
2. Double submit / duplicate delivery.
3. Hai request cạnh tranh cùng business key.
4. Worker chết sau commit nhưng trước ACK.
5. Event đến trễ hoặc sai thứ tự nếu domain có event stream.
6. External provider timeout/429/5xx nếu có integration.
7. Retry sau partial success.
8. Reconciliation/compensation khi không thể rollback side effect bên ngoài.

## 6. Hướng dẫn tích hợp vào main portal

1. Checkout final branch của capability cần học.
2. Review diff `baseline → invariant-safe → final`.
3. Chỉ đưa **final module** vào `main`; không merge implementation lỗi của baseline.
4. Giữ namespace/config/env/migration riêng; dùng shared `ExecutableLab` + `LabRegistry` + portal layout.
5. Đăng ký seed data qua seeder domain; không sửa shared layout nếu extension point hiện tại đủ.
6. Chạy `migrate:fresh --seed`, test, build asset và quality gates trước khi gọi integration hoàn tất.

## 7. Workshop 90–120 phút

- 15 phút: business story + invariant map.
- 20 phút: chạy baseline và dự đoán failure.
- 20 phút: diff invariant-safe, giải thích boundary.
- 20 phút: final architecture + async/database evidence.
- 15 phút: failure injection/retry/concurrency.
- 10–30 phút: team đề xuất trade-off và ADR.

## 8. Checklist review domain

- Source of truth của từng state đã rõ chưa?
- Business key/unique key có deterministic không?
- Có state transition bất hợp lệ nào controller vẫn gọi được không?
- Query hot path có index đúng access pattern không?
- N+1/pagination/cache invalidation đã được xem xét chưa?
- Async consumer có idempotent không? `retry_after` có lớn hơn worker timeout không?
- External side effect có reconciliation path không?
- PII/secret có lọt log/evidence/UI không?
- Có metric/log/correlation ID đủ debug production không?

## 9. Khi nào tách module/service

Chưa tách chỉ vì có nhiều class. Chỉ cân nhắc boundary mạnh hơn khi ownership, scaling, deploy cadence, security/compliance hoặc failure isolation khác nhau rõ rệt. Trước đó ưu tiên modular monolith với contract/event rõ ràng để training dễ quan sát.
