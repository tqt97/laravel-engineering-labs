# Diff Guide — Import user từ CSV

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. csv-baseline → template-method

```bash
git diff feat/user-csv-import/csv-baseline..feat/user-csv-import/template-method
```

## 2. template-method → parser-strategy

```bash
git diff feat/user-csv-import/template-method..feat/user-csv-import/parser-strategy
```

## 3. parser-strategy → row-pipeline

```bash
git diff feat/user-csv-import/parser-strategy..feat/user-csv-import/row-pipeline
```
