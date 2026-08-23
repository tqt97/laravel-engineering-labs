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

## 3. `state-machine`

- **Commit:** `feat(approval): enforce approval request lifecycle`
- **Requirement/Pressure:** Không cho approve/reject từ state không hợp lệ.
- **Branch trước:** `feat/approval/approval-chain`
- **Branch hiện tại:** `feat/approval/state-machine`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 4. `audit-trail`

- **Commit:** `feat(approval): record immutable approval decisions`
- **Requirement/Pressure:** Mọi quyết định cần evidence ai/lúc nào/lý do.
- **Branch trước:** `feat/approval/state-machine`
- **Branch hiện tại:** `feat/approval/audit-trail`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.

## 5. `escalation`

- **Commit:** `feat(approval): add overdue approval escalation`
- **Requirement/Pressure:** Workflow thực tế cần timeout/delegation/escalation.
- **Branch trước:** `feat/approval/audit-trail`
- **Branch hiện tại:** `feat/approval/escalation`
- **Mục đích training:** yêu cầu người học giải thích vì sao diff này cần tồn tại trước khi nói tên pattern.


## Unreleased — Full-stack demo surface

- Bổ sung Blade view, CSS/JS riêng, controller/route, config/env và feature page test.
- Bổ sung implementation guide từ cấu trúc đến lưu ý production.
