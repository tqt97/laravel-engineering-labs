# Database — api-retry

## Vai trò persistence

Retry/circuit breaker state phù hợp cache/Redis với TTL hơn relational DB. Business DB không nên bị dùng làm counter nóng.

## Vì sao không tạo table

- Pattern/mechanism của bài không sở hữu durable business state.
- Không tạo database chỉ để repository trông “enterprise”.
- Nếu requirement audit/compliance/history xuất hiện, thiết kế persistence phải được thêm như một phase riêng.
