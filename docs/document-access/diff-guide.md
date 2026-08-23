# Diff Guide — Phân quyền tài liệu

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. role-baseline → access-policy

```bash
git diff feat/document-access/role-baseline..feat/document-access/access-policy
```

## 2. access-policy → access-specifications

```bash
git diff feat/document-access/access-policy..feat/document-access/access-specifications
```

## 3. access-specifications → decision-chain

```bash
git diff feat/document-access/access-specifications..feat/document-access/decision-chain
```
