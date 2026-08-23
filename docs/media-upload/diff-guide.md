# Diff Guide — Upload & xử lý ảnh / file

Dùng các lệnh sau để theo dõi evolution theo đúng thứ tự:

## 1. local-baseline → storage-strategy

```bash
git diff feat/media-upload/local-baseline..feat/media-upload/storage-strategy
```

## 2. storage-strategy → processing-pipeline

```bash
git diff feat/media-upload/storage-strategy..feat/media-upload/processing-pipeline
```

## 3. processing-pipeline → cloud-adapter

```bash
git diff feat/media-upload/processing-pipeline..feat/media-upload/cloud-adapter
```
