# Diff Guide — Export dữ liệu dung lượng lớn

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. all-baseline → generator-stream

```bash
git diff feat/large-export/all-baseline..feat/large-export/generator-stream
```

## 2. generator-stream → chunking

```bash
git diff feat/large-export/generator-stream..feat/large-export/chunking
```

## 3. chunking → queued-parts

```bash
git diff feat/large-export/chunking..feat/large-export/queued-parts
```
