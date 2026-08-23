# Healthcare scheduling — Trainer Guide

## Mục tiêu

Người học phải giải thích được **vì sao thiết kế thay đổi**, không chỉ nhận diện pattern.

## Câu hỏi trước khi mở code

1. State nào là source of truth?
2. Invariant nào database có thể bảo vệ tốt hơn application check?
3. Retry có thể lặp side effect nào?
4. Nếu request timeout sau commit, client retry thì chuyện gì xảy ra?
5. Evidence nào đủ để chứng minh hệ thống đúng?

## Bài tập kết hợp

Dùng thứ tự `patient-consent → doctor-slot-booking → appointment-reminder → medical-record-access-audit`. Sau mỗi lab, yêu cầu team vẽ lại sequence diagram và nối output của capability trước thành input của capability sau. Không cho phép gọi controller-to-controller.

## Definition of done

- Happy path và failure path đều có test/evidence.
- Database constraint/index khớp invariant/query.
- Money không dùng float.
- Async side effect idempotent.
- Có reconciliation/compensation nếu external side effect không rollback được.
- Docs và ADR ghi trade-off, không chỉ mô tả class.
