# External API Resilience — Branch & Diff Guide

Tài liệu này dùng khi live training hoặc tự học bằng Git.

## 1. `feat/external-api/baseline`

**Commit:** `feat(integration): add direct shipping API baseline`

**Pressure:** Direct HTTP phù hợp một provider nhỏ.

```bash
git checkout feat/external-api/baseline
git diff main..feat/external-api/baseline --stat
git diff main..feat/external-api/baseline
```

## 2. `feat/external-api/adapter`

**Commit:** `refactor(integration): normalize providers behind shipping adapter`

**Pressure:** Adapter chống rò schema/provider vào application.

```bash
git checkout feat/external-api/adapter
git diff feat/external-api/baseline..feat/external-api/adapter --stat
git diff feat/external-api/baseline..feat/external-api/adapter
```

## 3. `feat/external-api/retry-backoff`

**Commit:** `feat(integration): add bounded retry and backoff policy`

**Pressure:** Chỉ retry transient failure, luôn bounded.

```bash
git checkout feat/external-api/retry-backoff
git diff feat/external-api/adapter..feat/external-api/retry-backoff --stat
git diff feat/external-api/adapter..feat/external-api/retry-backoff
```

## 4. `feat/external-api/circuit-breaker`

**Commit:** `feat(integration): add circuit breaker state machine`

**Pressure:** Provider lỗi kéo dài phải fail-fast thay vì khuếch đại.

```bash
git checkout feat/external-api/circuit-breaker
git diff feat/external-api/retry-backoff..feat/external-api/circuit-breaker --stat
git diff feat/external-api/retry-backoff..feat/external-api/circuit-breaker
```

## 5. `feat/external-api/rate-limit-observability`

**Commit:** `feat(integration): add rate budget and provider evidence`

**Pressure:** 429, latency, circuit state cần đo được.

```bash
git checkout feat/external-api/rate-limit-observability
git diff feat/external-api/circuit-breaker..feat/external-api/rate-limit-observability --stat
git diff feat/external-api/circuit-breaker..feat/external-api/rate-limit-observability
```

## Cách review history

```bash
git log --oneline --reverse main..feat/external-api/rate-limit-observability
```

Không đọc diff như thay đổi syntax. Với mỗi diff hãy đánh dấu: `requirement → invariant → responsibility → failure → test`.
