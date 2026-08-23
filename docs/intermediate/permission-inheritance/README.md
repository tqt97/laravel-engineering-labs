# Permission Inheritance

Branch: `feat/permission-inheritance/invariant-safe`  
Phase: `invariant-safe`

## Bài toán

Curriculum mô hình hóa **Permission Inheritance** theo hướng problem-first. Snapshot này chỉ chứa abstraction hợp lệ ở phase hiện tại.

## Runtime flow

```mermaid
flowchart LR
    UI[Blade + JS] --> Route --> Controller --> Domain[Application / Domain]
    Domain --> IO[(DB / Cache / Queue / External IO)]
    IO --> Domain --> UI
```

## Cách chạy

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Mở `http://localhost:8000/labs/permission-inheritance`.
