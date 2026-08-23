# Database — shipping-fee

## Vai trò persistence

Core calculator là stateless. Persist quote chỉ khi business cần audit/caching; không thêm table chỉ để phục vụ pattern.

## Vì sao không tạo table

- Pattern/mechanism của bài không sở hữu durable business state.
- Không tạo database chỉ để repository trông “enterprise”.
- Nếu requirement audit/compliance/history xuất hiện, thiết kế persistence phải được thêm như một phase riêng.
