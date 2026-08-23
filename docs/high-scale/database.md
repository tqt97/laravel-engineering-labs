# Database — high-scale

## Vai trò persistence

Đây là architecture decision lab, không có một schema duy nhất. Database design phải theo bounded context và measured bottleneck.

## Vì sao không tạo table

- Pattern/mechanism của bài không sở hữu durable business state.
- Không tạo database chỉ để repository trông “enterprise”.
- Nếu requirement audit/compliance/history xuất hiện, thiết kế persistence phải được thêm như một phase riêng.
