# Database — Notification

Phase `delivery-policy` hiện không sở hữu relational state. Đây là storage boundary có chủ ý; không tạo table/factory giả. Persistence chỉ được thêm khi requirement cần durable invariant.


## Ownership của phase `delivery-policy`

Phase này **không có migration business-state thuộc riêng feature `notification`**. Nếu branch chứa `create_failure_lab_tables.php`, đó là hạ tầng dùng chung của Integrated Lab Portal (stock/idempotency failure demo), không được xem là schema của feature này.

Không tạo table/factory giả để đạt checklist. Khi requirement của feature cần durable state, migration phải xuất hiện ở đúng phase và database guide của phase đó phải mô tả business key, constraint, index, transaction/lock và retention tương ứng.

## Fixture

`DatabaseSeeder`/TrainingFixtures có thể tồn tại do portal/shared runtime. Chúng không chứng minh feature này sở hữu relational aggregate.
