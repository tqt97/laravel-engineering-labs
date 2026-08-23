# Email Verification Token Lifecycle

> **Curriculum:** `email-verification` · **Phase:** `Single consume` · **Branch:** `feat/email-verification/single-consume`

README này chỉ mô tả bài toán **Email Verification Token Lifecycle**. README tổng quan toàn repository nằm trên branch `main`.

## Bài toán

Token plaintext, không expiry hoặc resend vô hạn làm yếu security và UX.

## Invariant

> Token chỉ dùng một lần, có expiry, lưu hash và resend bị throttle.

## Pattern/mechanism

**State, Token Policy, Rate Limit**

## Điều hướng

- Phase trước: `feat/email-verification/resend-throttle`.
- Đây là phase cuối hiện tại.

## Tài liệu

- Full feature guide: [`docs/email-verification/README.md`](docs/email-verification/README.md).
- Changelog: [`docs/email-verification/CHANGELOG.md`](docs/email-verification/CHANGELOG.md).
- Database: [`docs/email-verification/database.md`](docs/email-verification/database.md)

## Diff

```bash
git diff feat/email-verification/resend-throttle..feat/email-verification/single-consume -- app tests database
```

## Test

```bash
php artisan test --filter=EmailVerification
```

## Ví dụ domain ở final phase

- `VerificationTokenState`: implementation tập trung vào invariant thực tế của bài.
- Test tương ứng nằm trong `tests/Unit/Labs/EmailVerification/VerificationTokenStateTest.php`.


## Runtime UI của feature

Final branch có demo Blade chạy tại `GET /labs/email-verification`.

- Controller: `app/Http/Controllers/Labs/EmailVerificationDemoController.php`
- View: `resources/views/email-verification/index.blade.php`
- CSS: `resources/css/features/email-verification.css`
- JavaScript: `resources/js/features/email-verification.js`
- Config: `config/email-verification.php`
- ENV prefix: `LAB_EMAIL_VERIFICATION_*`
- Database: `docs/email-verification/database.md`
- Hướng dẫn triển khai: `docs/email-verification/implementation-guide.md`

Chạy frontend:

```bash
npm install
npm run dev
```


## Chạy branch hiện tại

```bash
git checkout feat/email-verification/single-consume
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
