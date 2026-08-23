# Database — Third Party Sync

Phase `vendor-adapter` hiện không sở hữu relational state. Đây là storage boundary có chủ ý; không tạo table/factory giả. Persistence chỉ được thêm khi requirement cần durable invariant.
