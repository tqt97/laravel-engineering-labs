# Database — federated-search

## Vai trò persistence

Core composite search không sở hữu dữ liệu; mỗi adapter đọc từ source riêng. Nếu có local search index, schema thuộc indexing subsystem.

## Vì sao không tạo table

- Pattern/mechanism của bài không sở hữu durable business state.
- Không tạo database chỉ để repository trông “enterprise”.
- Nếu requirement audit/compliance/history xuất hiện, thiết kế persistence phải được thêm như một phase riêng.
