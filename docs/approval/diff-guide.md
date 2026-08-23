# Approval Workflow — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/approval/baseline`

**Commit:** `feat(approval): add amount based approval baseline`

**Pressure:** if/else theo amount hoạt động khi policy nhỏ.

```bash
git checkout feat/approval/baseline
git diff main..feat/approval/baseline --stat
git diff main..feat/approval/baseline
```

## 2. `feat/approval/approval-chain`

**Commit:** `refactor(approval): model approvers as responsibility chain`

**Pressure:** Chain biểu diễn cấp phê duyệt tuần tự.

```bash
git checkout feat/approval/approval-chain
git diff feat/approval/baseline..feat/approval/approval-chain --stat
git diff feat/approval/baseline..feat/approval/approval-chain
```

## 3. `feat/approval/state-machine`

**Commit:** `feat(approval): enforce approval request lifecycle`

**Pressure:** Không cho approve/reject từ state không hợp lệ.

```bash
git checkout feat/approval/state-machine
git diff feat/approval/approval-chain..feat/approval/state-machine --stat
git diff feat/approval/approval-chain..feat/approval/state-machine
```

## 4. `feat/approval/audit-trail`

**Commit:** `feat(approval): record immutable approval decisions`

**Pressure:** Mọi quyết định cần evidence ai/lúc nào/lý do.

```bash
git checkout feat/approval/audit-trail
git diff feat/approval/state-machine..feat/approval/audit-trail --stat
git diff feat/approval/state-machine..feat/approval/audit-trail
```

## 5. `feat/approval/escalation`

**Commit:** `feat(approval): add overdue approval escalation`

**Pressure:** Workflow thực tế cần timeout/delegation/escalation.

```bash
git checkout feat/approval/escalation
git diff feat/approval/audit-trail..feat/approval/escalation --stat
git diff feat/approval/audit-trail..feat/approval/escalation
```

## Cách review history

```bash
git log --oneline --reverse main..feat/approval/escalation
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
