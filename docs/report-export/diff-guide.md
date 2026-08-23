# Diff Guide — Xuất báo cáo CSV / Excel / PDF

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. csv-baseline → format-strategy

```bash
git diff feat/report-export/csv-baseline..feat/report-export/format-strategy
```

## 2. format-strategy → exporter-factory

```bash
git diff feat/report-export/format-strategy..feat/report-export/exporter-factory
```

## 3. exporter-factory → template-method

```bash
git diff feat/report-export/exporter-factory..feat/report-export/template-method
```
