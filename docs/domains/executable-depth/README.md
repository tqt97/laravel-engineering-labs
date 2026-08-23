# Executable Domain Depth

Lớp này nối các capability riêng lẻ thành một luồng sản phẩm có state thật, transaction thật và evidence xuyên boundary.

## Bốn nhánh chuyên sâu

- `feat/domain-depth/ecommerce-executable`
- `feat/domain-depth/realtime-executable`
- `feat/domain-depth/marketplace-executable`
- `feat/domain-depth/finance-executable`

## Contract chung

Mỗi nhánh phải có aggregate state, transactional outbox, projection/read model, external attempt log, correlation ID, idempotency key, fake provider, reconciliation, factory/seeder, executable UI lab và failure injection.

```mermaid
flowchart LR
  UI[Lab Portal] --> APP[Application flow]
  APP --> TX[(PostgreSQL transaction)]
  TX --> AGG[Aggregate]
  TX --> OUT[Outbox]
  OUT --> PUB[Publisher / Queue]
  PUB --> PROJ[Projection]
  PUB --> EXT[Fake external provider]
  EXT --> REC[Reconciliation]
  PROJ --> UI
  REC --> UI
```

## Failure model

- Timeout sau commit: command retry không được lặp business side effect.
- Duplicate event: consumer phải dedupe bằng business/event identity.
- Provider timeout: trạng thái local và external result phải được reconcile, không đoán.
- Projection gap/out-of-order: read model không được âm thầm apply version sai.

## Cách chạy

Sau khi checkout một nhánh:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Mở Lab Portal và chọn category `Domain Depth Executable`.
