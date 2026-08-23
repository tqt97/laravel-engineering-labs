# Database — Adaptive backpressure

## Quyết định storage

Core demo **không sở hữu relational table**. Bài này tập trung `admission control, concurrency limit` và state chính nằm ở policy/cache/external boundary hoặc được tính từ source of truth khác.

Không tạo table giả chỉ để đạt checklist vì điều đó làm người học hiểu sai ownership. Nếu production cần audit/config bền vững, thêm schema ở boundary sở hữu state chứ không đặt ngẫu nhiên trong lab.

## Khi nào mới cần DB?

- Khi có business state phải tồn tại qua request/process restart.
- Khi invariant cần unique/FK/check/transaction guarantee.
- Khi audit/reconciliation cần durable evidence.

## Review

- Không dùng DB làm cache nếu cache/store khác phù hợp hơn.
- Không persist derived state nếu có thể rebuild an toàn.
- Nếu thêm DB sau này, cập nhật migration + model/factory/seeder + query/index test.
