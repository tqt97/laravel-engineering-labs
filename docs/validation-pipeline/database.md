# Database — validation-pipeline

## Vai trò persistence

Validation pipeline là pure/application behavior; không cần persistence riêng.

## Vì sao không tạo table

- Pattern/mechanism của bài không sở hữu durable business state.
- Không tạo database chỉ để repository trông “enterprise”.
- Nếu requirement audit/compliance/history xuất hiện, thiết kế persistence phải được thêm như một phase riêng.
