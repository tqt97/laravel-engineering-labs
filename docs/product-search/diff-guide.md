# Diff Guide — Search + Filter sản phẩm

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. query-baseline → specifications

```bash
git diff feat/product-search/query-baseline..feat/product-search/specifications
```

## 2. specifications → query-builder

```bash
git diff feat/product-search/specifications..feat/product-search/query-builder
```

## 3. query-builder → pagination-indexing

```bash
git diff feat/product-search/query-builder..feat/product-search/pagination-indexing
```
