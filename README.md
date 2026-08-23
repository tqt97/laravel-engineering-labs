# Email Verification Token Lifecycle

> **Curriculum:** `email-verification` · **Phase:** `Hashed expiring token` · **Branch:** `feat/email-verification/hashed-expiring-token`

README này chỉ mô tả bài toán **Email Verification Token Lifecycle**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Token plaintext, không expiry hoặc resend vô hạn làm yếu security và UX.

## Invariant

> Token chỉ dùng một lần, có expiry, lưu hash và resend bị throttle.

## Pattern/mechanism

**State, Token Policy, Rate Limit**

## Điều hướng

- Phase trước: `feat/email-verification/token-baseline`.
- Phase tiếp theo: `feat/email-verification/resend-throttle`.

## Tài liệu

- Full feature guide: [`docs/email-verification/README.md`](docs/email-verification/README.md).
- Changelog: [`docs/email-verification/CHANGELOG.md`](docs/email-verification/CHANGELOG.md).

## Diff

```bash
git diff feat/email-verification/token-baseline..feat/email-verification/hashed-expiring-token -- app tests database
```

## Test

```bash
php artisan test --filter=EmailVerification
```


## Chạy branch hiện tại

```bash
git checkout feat/email-verification/hashed-expiring-token
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

- UI: `http://localhost:8000/labs/email-verification`
- Docs: `docs/email-verification/README.md`
- Implementation: `docs/email-verification/implementation-guide.md`
- Database: `docs/email-verification/database.md`
- Deployment: `docs/email-verification/deployment-guide.md`
- Review: `docs/email-verification/review-checklist.md`
