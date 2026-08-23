# Diff Guide — Audit Log

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. inline-baseline → domain-observer

```bash
git diff feat/audit-log/inline-baseline..feat/audit-log/domain-observer
```

## 2. domain-observer → service-decorator

```bash
git diff feat/audit-log/domain-observer..feat/audit-log/service-decorator
```

## 3. service-decorator → correlation-context

```bash
git diff feat/audit-log/service-decorator..feat/audit-log/correlation-context
```
