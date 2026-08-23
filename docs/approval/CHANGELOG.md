# Changelog — Approval Workflow

Changelog này mô tả **lý do kiến trúc** chứ không chỉ liệt kê file.

## 1. `baseline`

- **Commit:** `feat(approval): add amount based approval baseline`
- **Requirement/Pressure:** if/else theo amount hoạt động khi policy nhỏ.
- **Branch trước:** `main`
- **Branch hiện tại:** `feat/approval/baseline`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 2. `approval-chain`

- **Commit:** `refactor(approval): model approvers as responsibility chain`
- **Requirement/Pressure:** Chain biểu diễn cấp phê duyệt tuần tự.
- **Branch trước:** `feat/approval/baseline`
- **Branch hiện tại:** `feat/approval/approval-chain`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.
