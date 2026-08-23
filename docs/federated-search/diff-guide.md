# Diff Guide — Search nhiều nguồn

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. single-source → source-adapters

```bash
git diff feat/federated-search/single-source..feat/federated-search/source-adapters
```

## 2. source-adapters → composite-search

```bash
git diff feat/federated-search/source-adapters..feat/federated-search/composite-search
```

## 3. composite-search → ranking-strategy

```bash
git diff feat/federated-search/composite-search..feat/federated-search/ranking-strategy
```
