# Queue & Reconciliation

## Production-like mode

```bash
php artisan queue:work redis --queue=domain-depth --tries=3 --timeout=10
```

`PublishMarketplaceOutboxJob` là queue boundary mẫu. Queue delivery được coi là **at-least-once**, nên projection và external boundary phải idempotent.

## Retry rule

- Retry timeout/429/5xx có giới hạn.
- Không retry 4xx business/validation mù quáng.
- Nếu external response timeout sau khi provider có thể đã nhận request, lưu `unknown` và reconcile bằng idempotency key.
- `retry_after` của worker phải lớn hơn timeout thực thi job.

## Reconciliation

Reconciler không đoán từ local exception. Nó hỏi provider truth theo stable identity rồi cập nhật `provider_reference`, `status`, `reconciled_at`.
