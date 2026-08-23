# Domain Depth — Hướng dẫn kết hợp các case thành hệ thống

Mục tiêu của tầng Domain Depth là chuyển từ **case độc lập** sang **product journey**. Mỗi domain có `integration-guide.md`, `architecture.md`, `training-guide.md`.

## Cách học

1. Chọn một domain gần sản phẩm thật.
2. Đọc architecture map để hiểu capability ownership.
3. Chạy từng final lab nhưng luôn review branch evolution trước.
4. Dùng integration guide để nối các capability qua application contract/event/outbox.
5. Chạy failure scenario xuyên capability: duplicate, concurrency, timeout, out-of-order, partial success.
6. Viết ADR cho boundary/trade-off.

## Quy tắc kết hợp

- Không merge baseline implementation vào portal.
- Không gọi controller-to-controller.
- Không share table chỉ để tiện query.
- Không dùng queue như cách né transaction design.
- Không claim exactly-once khi provider không hỗ trợ.
- Không giữ network call trong DB transaction dài.
- Read model có thể denormalize; write invariant vẫn thuộc owner.

## Domain guides

- [Thương mại điện tử](ecommerce/integration-guide.md) — `Catalog → Pricing → Cart → Inventory → Checkout → Fulfillment → Return/Refund`
- [Blog / CMS](blog/integration-guide.md) — `Authoring → Revision → Moderation → Schedule → Publish → Discussion`
- [Realtime / Collaboration](realtime/integration-guide.md) — `Presence → Typing → Message → ACK/Retry → Conflict resolution`
- [Sportsbook](sportsbook/integration-guide.md) — `Market/Odds → Bet validation → Accepted snapshot → Settlement → Correction`
- [SaaS B2B](saas/integration-guide.md) — `Tenant → Invite → Entitlement/Seat → Plan change → Usage → Billing`
- [Marketplace](marketplace/integration-guide.md) — `Seller listing → Approval → Order economics → Escrow → Payout`
- [Logistics](logistics/integration-guide.md) — `Order handoff → Capacity → Route plan → Shipment timeline → Delivery evidence`
- [Healthcare scheduling](healthcare/integration-guide.md) — `Consent → Slot booking → Reminder → Access audit`
- [Education / LMS](education/integration-guide.md) — `Enrollment → Attempt → Submission → Grading → Publication`
- [Social network](social/integration-guide.md) — `Follow graph → Reaction → Feed fanout → Report/Moderation`
- [Finance / Accounting](finance/integration-guide.md) — `Expense → Approval → Ledger → Reconciliation → Period close`
- [Media / Streaming](media/integration-guide.md) — `Entitlement → Processing → Playback → Live session`
