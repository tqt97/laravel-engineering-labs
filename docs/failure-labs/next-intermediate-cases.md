# Danh sách bài toán trung cấp nên bổ sung tiếp

Tiêu chí lựa chọn: dev Laravel thường gặp, business dễ hiểu, có failure/invariant rõ, không cần microservice để thấy giá trị.

| Ưu tiên | Bài toán | Pressure thực tế | Kiến thức chính |
|---|---|---|---|
| P0 | **Giữ chỗ tồn kho có thời hạn** | User giữ hàng rồi bỏ checkout | Reservation, TTL, scheduler, state |
| P0 | **Đặt lịch / appointment tránh trùng** | Hai người đặt cùng slot | Unique/exclusion constraint, transaction |
| P0 | **Upload file lớn resumable** | Network rớt giữa upload | Chunk, checksum, resume, cleanup |
| P0 | **Excel import có preview trước commit** | File sai nhưng đã ghi nửa chừng | Staging table, validation pipeline, transaction |
| P0 | **Đổi email tài khoản an toàn** | Email mới cần verify trước khi thay | State, token lifecycle, uniqueness |
| P0 | **Login lockout chống brute force** | Sai password liên tục | Rate limit, sliding window, audit |
| P0 | **Giỏ hàng hết hạn** | Cart stale giữ giá cũ | Expiry policy, recalculation, snapshot |
| P0 | **Coupon usage limit dưới concurrency** | Còn 1 lượt nhưng nhiều checkout | Atomic counter, unique redemption |
| P0 | **Webhook replay & out-of-order** | Event mới đến trước event cũ | Event version, dedupe, ordering policy |
| P0 | **Gửi email tránh duplicate** | Queue retry sau timeout | Delivery key, outbox/idempotency |
| P1 | **Job progress theo %** | Import/export lâu không biết tiến độ | Progress store, polling/SSE, cancellation |
| P1 | **Cancel long-running job** | User muốn dừng export/import | Cooperative cancellation, checkpoint |
| P1 | **Search autocomplete** | Query mỗi keystroke gây tải | Debounce, cache, prefix index |
| P1 | **Recent activity / timeline** | Nhiều event cần paginate ổn định | Cursor pagination, polymorphic event feed |
| P1 | **Unread counter** | Counter lệch giữa nhiều thiết bị | Materialized counter, reconciliation |
| P1 | **API request deduplication** | Frontend double-click/double submit | Idempotency middleware, request fingerprint |
| P1 | **Optimistic UI + conflict** | Hai tab cùng sửa record | ETag/version, 409 conflict, merge policy |
| P1 | **Temporary download URL** | File private cần link hết hạn | Signed URL, authorization, expiry |
| P1 | **Role/permission inheritance** | Permission user/team/project chồng nhau | Policy composition, deny precedence |
| P1 | **Timezone booking** | DST/timezone làm lệch lịch | UTC storage, local display, boundary validation |
| P1 | **Search indexing async** | DB commit xong index chưa cập nhật | Outbox, eventual consistency, reindex |
| P1 | **Read replica lag** | Vừa ghi xong đọc replica chưa thấy | Read-your-write, sticky connection |
| P1 | **Cache invalidation theo tag** | Product update nhưng list cache stale | Cache dependency, tags/version keys |
| P1 | **Config rollout theo tenant** | Thay config không áp cho tất cả cùng lúc | Versioned config, rollout strategy |
| P1 | **CSV export bảo vệ dữ liệu nhạy cảm** | Role khác nhau được xem cột khác nhau | Projection policy, audit, masking |
| P1 | **Bulk delete có undo window** | User xóa nhầm hàng trăm record | Soft delete batch, undo token, expiry |
| P2 | **Approval có delegation** | Manager nghỉ phép | Chain, delegation window, audit |
| P2 | **Payment reconciliation từ bank statement** | Provider state và DB lệch nhau | Matching policy, exception queue |
| P2 | **Inventory transfer giữa kho** | Source giảm nhưng destination chưa tăng | State machine, ledger, compensation |
| P2 | **Notification preference inheritance** | Org/team/user override nhau | Configuration precedence, specification |

## Thứ tự đề xuất triển khai

Nhóm đầu nên làm ngay vì có thể demo failure rất trực quan:

```text
Coupon concurrency
→ Appointment conflict
→ Job progress/cancel
→ Double-submit idempotency
→ Optimistic edit conflict
→ Webhook out-of-order
→ Read replica lag
→ Cache invalidation
```

Nhóm này tạo bridge tốt từ Everyday Laravel sang Reliability mà vẫn không quá nặng như Saga hay distributed transaction.
