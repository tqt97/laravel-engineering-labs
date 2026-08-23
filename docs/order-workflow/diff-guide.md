# Order Workflow — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/order-workflow/baseline`

**Commit:** `feat(order-workflow): add naive order workflow`

**Pressure:** Service procedural dễ hiểu lúc ít trạng thái.

```bash
git checkout feat/order-workflow/baseline
git diff main..feat/order-workflow/baseline --stat
git diff main..feat/order-workflow/baseline
```

## 2. `feat/order-workflow/state-machine`

**Commit:** `refactor(order-workflow): model explicit order state transitions`

**Pressure:** State transition trở thành business invariant có thể test.

```bash
git checkout feat/order-workflow/state-machine
git diff feat/order-workflow/baseline..feat/order-workflow/state-machine --stat
git diff feat/order-workflow/baseline..feat/order-workflow/state-machine
```

## 3. `feat/order-workflow/commands`

**Commit:** `refactor(order-workflow): express order actions as commands`

**Pressure:** Command tách intent khỏi transport/controller.

```bash
git checkout feat/order-workflow/commands
git diff feat/order-workflow/state-machine..feat/order-workflow/commands --stat
git diff feat/order-workflow/state-machine..feat/order-workflow/commands
```

## 4. `feat/order-workflow/domain-events`

**Commit:** `feat(order-workflow): publish domain events after transitions`

**Pressure:** Observer giảm coupling với email/analytics/notification.

```bash
git checkout feat/order-workflow/domain-events
git diff feat/order-workflow/commands..feat/order-workflow/domain-events --stat
git diff feat/order-workflow/commands..feat/order-workflow/domain-events
```

## 5. `feat/order-workflow/orchestration`

**Commit:** `feat(order-workflow): add explicit workflow orchestrator`

**Pressure:** Orchestrator làm rõ step, failure và compensation boundary.

```bash
git checkout feat/order-workflow/orchestration
git diff feat/order-workflow/domain-events..feat/order-workflow/orchestration --stat
git diff feat/order-workflow/domain-events..feat/order-workflow/orchestration
```

## Cách review history

```bash
git log --oneline --reverse main..feat/order-workflow/orchestration
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
