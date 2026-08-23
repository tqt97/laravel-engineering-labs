# Hướng dẫn triển khai — Video Processing Pipeline

## 1. Đọc trước khi chạy

- Bài toán: Upload video cần transcode nhiều rendition.
- Invariant: Mỗi rendition idempotent và trạng thái tổng hợp phản ánh partial failure.
- Cơ chế final: job DAG + idempotent artifact key.

## 2. Cấu trúc

```text
app/Labs/Domains/Media/VideoProcessingPipelineLab.php
config/lab-video-processing-pipeline.php
resources/views/labs/intermediate/features/video-processing-pipeline.blade.php
resources/css/features/video-processing-pipeline.css
resources/js/features/video-processing-pipeline.js
tests/Feature/Domains/Media/VideoProcessingPipelineLabTest.php
docs/domains/media/video-processing-pipeline/
```

## 3. Config/ENV

```dotenv
LAB_VIDEO_PROCESSING_PIPELINE_ENABLED=true
LAB_VIDEO_PROCESSING_PIPELINE_MODE=safe
```

## 4. Chạy

```bash
composer install && npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

## 5. Test và review

```bash
php artisan test --filter=VideoProcessingPipelineLabTest
./vendor/bin/pint --test
npm run build
```

Khi có PostgreSQL runtime, kiểm tra query/index/lock evidence thay vì suy đoán. Với async, xác minh retry_after > worker timeout và consumer idempotent.
