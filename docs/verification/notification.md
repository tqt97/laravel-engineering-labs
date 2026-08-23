# Verification — Notification Case Study

## Trạng thái trong artifact hiện tại

### PASS
- PHP 8.4 syntax lint cho toàn bộ `app/`, `tests/`, `database/`, `bootstrap/`, `config/`, `routes/`.
- Git branch ancestry theo đúng curriculum từ `main` đến `feat/notification/final`.
- Working tree sạch sau khi tạo artifact.
- Mỗi pressure lớn có code/test tương ứng trong branch của phase đó.

### BLOCKED trong môi trường tạo artifact
- `composer install`: container không có Composer và không resolve được Internet để tải Composer/dependencies.
- `php artisan test`: chưa có `vendor/` nên Laravel/PHPUnit runtime chưa thể boot.
- `vendor/bin/pint`: chưa có dependency runtime.
- Migration runtime test với SQLite/PostgreSQL: phụ thuộc `vendor/`.

## Cách verify sau khi clone trên máy developer

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan test
./vendor/bin/pint --test
bash scripts/verify-static.sh
```

Với các phase queue/idempotency production-like, nên chạy thêm Redis/PostgreSQL thật trước buổi training reliability để kiểm chứng shared lock, retry và migration behavior ngoài SQLite test environment.
