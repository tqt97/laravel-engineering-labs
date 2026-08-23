# Diff Guide — Retry External API

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. direct-client → client-decorator

```bash
git diff feat/api-retry/direct-client..feat/api-retry/client-decorator
```

## 2. client-decorator → retry-backoff

```bash
git diff feat/api-retry/client-decorator..feat/api-retry/retry-backoff
```

## 3. retry-backoff → circuit-breaker

```bash
git diff feat/api-retry/retry-backoff..feat/api-retry/circuit-breaker
```
