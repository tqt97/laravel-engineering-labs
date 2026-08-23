# Database — external-api

## Vai trò persistence

Circuit breaker/rate-limit state dùng cache/Redis. Chỉ persist integration attempts khi có audit/compliance requirement.

## Vì sao không tạo table

- Pattern/mechanism của bài không sở hữu durable business state.
- Không tạo database chỉ để repository trông “enterprise”.
- Nếu requirement audit/compliance/history xuất hiện, thiết kế persistence phải được thêm như một phase riêng.
