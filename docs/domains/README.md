# Domain Case Catalog

Các case bổ sung theo domain phổ biến. Mỗi bài có `baseline → invariant-safe → final`, executable lab, UI, test và docs riêng.

## Ecommerce

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 1 | [Product Variant Stock](ecommerce/product-variant-stock/README.md) | composite business key + atomic stock mutation | `feat/domain-ecommerce/product-variant-stock/final` |
| 1 | [Product Price History](ecommerce/product-price-history/README.md) | effective-dated rows + immutable history | `feat/domain-ecommerce/product-price-history/final` |
| 2 | [Cart Price Refresh](ecommerce/cart-price-refresh/README.md) | price snapshot + revalidation policy | `feat/domain-ecommerce/cart-price-refresh/final` |
| 3 | [Order Split Fulfillment](ecommerce/order-split-fulfillment/README.md) | allocation ledger + idempotent fulfillment state | `feat/domain-ecommerce/order-split-fulfillment/final` |

## Blog

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 1 | [Post Revision History](blog/post-revision-history/README.md) | immutable revision + current pointer | `feat/domain-blog/post-revision-history/final` |
| 1 | [Comment Threading](blog/comment-threading/README.md) | adjacency list + depth policy | `feat/domain-blog/comment-threading/final` |
| 2 | [Scheduled Publishing](blog/scheduled-publishing/README.md) | state transition + idempotent scheduler claim | `feat/domain-blog/scheduled-publishing/final` |
| 3 | [Content Moderation Queue](blog/content-moderation-queue/README.md) | claim lease + moderation state machine | `feat/domain-blog/content-moderation-queue/final` |

## Realtime

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 1 | [Realtime Presence Room](realtime/presence-room/README.md) | heartbeat + TTL presence set | `feat/domain-realtime/presence-room/final` |
| 1 | [Typing Indicator](realtime/typing-indicator/README.md) | debounce + ephemeral TTL event | `feat/domain-realtime/typing-indicator/final` |
| 2 | [Chat Message Delivery](realtime/chat-message-delivery/README.md) | client idempotency key + monotonic sequence | `feat/domain-realtime/chat-message-delivery/final` |
| 3 | [Collaborative Edit Conflict](realtime/collaborative-edit-conflict/README.md) | optimistic version + conflict evidence | `feat/domain-realtime/collaborative-edit-conflict/final` |

## Sportsbook

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 1 | [Bet Slip Validation](sportsbook/bet-slip-validation/README.md) | validation pipeline + immutable accepted snapshot | `feat/domain-sportsbook/bet-slip-validation/final` |
| 2 | [Odds Snapshot](sportsbook/odds-snapshot/README.md) | versioned odds snapshot + compare-and-confirm | `feat/domain-sportsbook/odds-snapshot/final` |
| 3 | [Settlement Ledger](sportsbook/settlement-ledger/README.md) | append-only ledger + compensating entry | `feat/domain-sportsbook/settlement-ledger/final` |
| 4 | [Live Event Feed Ordering](sportsbook/live-event-feed-ordering/README.md) | ordered event projection + gap recovery | `feat/domain-sportsbook/live-event-feed-ordering/final` |

## Saas

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 1 | [Subscription Seat Limit](saas/subscription-seat-limit/README.md) | entitlement policy + atomic seat allocation | `feat/domain-saas/subscription-seat-limit/final` |
| 1 | [Tenant Invitation](saas/tenant-invitation/README.md) | hashed token + scoped invitation state | `feat/domain-saas/tenant-invitation/final` |
| 2 | [Plan Change Proration](saas/plan-change-proration/README.md) | money value + proration policy | `feat/domain-saas/plan-change-proration/final` |
| 3 | [Usage Metering](saas/usage-metering/README.md) | idempotent meter event + aggregate projection | `feat/domain-saas/usage-metering/final` |

## Marketplace

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 1 | [Seller Product Approval](marketplace/seller-product-approval/README.md) | approval state + versioned listing | `feat/domain-marketplace/seller-product-approval/final` |
| 2 | [Marketplace Commission](marketplace/commission-calculation/README.md) | strategy + immutable fee snapshot | `feat/domain-marketplace/commission-calculation/final` |
| 3 | [Escrow Release](marketplace/escrow-release/README.md) | ledger + guarded state transition | `feat/domain-marketplace/escrow-release/final` |
| 4 | [Seller Payout Batch](marketplace/seller-payout-batch/README.md) | claim batch + idempotent payout reconciliation | `feat/domain-marketplace/seller-payout-batch/final` |

## Logistics

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 1 | [Shipment Status Timeline](logistics/shipment-status/README.md) | adapter mapping + canonical state timeline | `feat/domain-logistics/shipment-status/final` |
| 2 | [Delivery Slot Capacity](logistics/delivery-slot-capacity/README.md) | atomic capacity reservation + expiry | `feat/domain-logistics/delivery-slot-capacity/final` |
| 3 | [Route Stop Sequencing](logistics/route-stop-sequencing/README.md) | versioned route plan + acknowledgement | `feat/domain-logistics/route-stop-sequencing/final` |
| 2 | [Proof Of Delivery](logistics/proof-of-delivery/README.md) | immutable evidence record + object storage reference | `feat/domain-logistics/proof-of-delivery/final` |

## Healthcare

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 1 | [Appointment Reminder](healthcare/appointment-reminder/README.md) | dedupe key + notification schedule | `feat/domain-healthcare/appointment-reminder/final` |
| 2 | [Doctor Slot Booking](healthcare/doctor-slot-booking/README.md) | unique/exclusion constraint + transaction | `feat/domain-healthcare/doctor-slot-booking/final` |
| 2 | [Patient Consent Version](healthcare/patient-consent/README.md) | versioned consent + immutable acceptance | `feat/domain-healthcare/patient-consent/final` |
| 3 | [Medical Record Access Audit](healthcare/medical-record-access-audit/README.md) | policy + append-only audit trail | `feat/domain-healthcare/medical-record-access-audit/final` |

## Education

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 1 | [Course Enrollment Capacity](education/course-enrollment/README.md) | atomic capacity + waitlist | `feat/domain-education/course-enrollment/final` |
| 1 | [Quiz Attempt State](education/quiz-attempt/README.md) | attempt state machine + deadline | `feat/domain-education/quiz-attempt/final` |
| 2 | [Assignment Deadline](education/assignment-deadline/README.md) | deadline policy + immutable submission revision | `feat/domain-education/assignment-deadline/final` |
| 3 | [Grade Publication](education/grade-publication/README.md) | draft/publish state + audit revision | `feat/domain-education/grade-publication/final` |

## Social

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 1 | [Follow Relationship](social/follow-relationship/README.md) | composite unique + idempotent command | `feat/domain-social/follow-relationship/final` |
| 2 | [Reaction Counter](social/reaction-counter/README.md) | unique reaction + projection rebuild | `feat/domain-social/reaction-counter/final` |
| 3 | [Social Feed Fanout](social/feed-fanout/README.md) | outbox + idempotent fanout consumer | `feat/domain-social/feed-fanout/final` |
| 2 | [Content Report Moderation](social/content-report-moderation/README.md) | aggregation case + moderation workflow | `feat/domain-social/content-report-moderation/final` |

## Finance

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 1 | [Expense Approval](finance/expense-approval/README.md) | approval policy + immutable decision trail | `feat/domain-finance/expense-approval/final` |
| 2 | [Wallet Ledger](finance/wallet-ledger/README.md) | double-entry-like ledger + idempotency key | `feat/domain-finance/wallet-ledger/final` |
| 3 | [Bank Reconciliation](finance/bank-statement-reconciliation/README.md) | reconciliation matcher + exception queue | `feat/domain-finance/bank-statement-reconciliation/final` |
| 4 | [Monthly Accounting Close](finance/monthly-closing/README.md) | period lock + compensating journal | `feat/domain-finance/monthly-closing/final` |

## Media

| Level | Case | Trọng tâm | Branch final |
|---:|---|---|---|
| 2 | [Video Processing Pipeline](media/video-processing-pipeline/README.md) | job DAG + idempotent artifact key | `feat/domain-media/video-processing-pipeline/final` |
| 1 | [Media Entitlement](media/media-entitlement/README.md) | policy + entitlement snapshot/cache | `feat/domain-media/media-entitlement/final` |
| 1 | [Playback Progress](media/playback-progress/README.md) | monotonic timestamp/version merge | `feat/domain-media/playback-progress/final` |
| 3 | [Live Stream Session](media/live-stream-session/README.md) | lease + fencing token + heartbeat | `feat/domain-media/live-stream-session/final` |

