# Database — Soft Delete Lifecycle

Phase `delete-baseline` hiện không sở hữu relational state. Đây là storage boundary có chủ ý; không tạo table/factory giả. Persistence chỉ được thêm khi requirement cần durable invariant.
