# Chiến lược tích hợp các curriculum vào `main`

## Quyết định

**Không merge cơ học toàn bộ `feat/*` vào `main`.**

`main` nên trở thành một **Lab Portal chạy được**, nhưng code được đưa vào bằng integration commit có chọn lọc từ final branch, không phải merge toàn bộ lịch sử của mỗi curriculum.

## Vì sao không merge tất cả branch?

1. Nhiều curriculum cố tình có code baseline sai hoặc naive. Merge history mang cả implementation không còn đại diện cho trạng thái final.
2. Các branch hiện được thiết kế độc lập từ `main`; route/config/resource có thể ghi đè nhau.
3. Git graph hàng trăm merge commit làm khó đọc hơn, trong khi mục tiêu hiện tại của branch là phục vụ `git diff` tuyến tính.
4. Một số curriculum dùng cùng tên concept nhưng khác teaching context; portal cần namespace rõ ràng.
5. Main cần release quality cao hơn branch lesson: route không conflict, DB migration compatible, UI thống nhất, config/env đầy đủ.

## Mô hình hai lớp

```text
                    Laravel Engineering Lab
                              │
              ┌───────────────┴────────────────┐
              │                                │
      Curriculum branches                  main portal
              │                                │
       Naive → Final                   Final runnable modules
       git diff/reasoning               Search/run/evidence
```

## Điều kiện để một feature được tích hợp vào portal

- Final branch đã có test và docs.
- Namespace `App\\Labs\\<Feature>` không conflict.
- Route nằm dưới `/labs/<feature>`.
- Config có prefix riêng.
- ENV có prefix riêng.
- Migration có ownership rõ và tên table không generic.
- View/assets không rò secret.
- Có demo state deterministic hoặc reset được.
- Failure lab phải trả structured evidence.
- UI phải nói rõ scenario nào chỉ tái hiện được dưới PHP-FPM/Sail/Redis/PostgreSQL.

## Git workflow đề xuất

```text
feat/booking/*
      ↓
feat/booking/contention-observability
      ↓
review final curriculum
      ↓
main: feat(portal): integrate booking lab
```

Không xóa branch sau integration. Branch là giáo trình; main là sản phẩm demo.
