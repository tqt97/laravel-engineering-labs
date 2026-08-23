# UI Layout & Asset Inheritance

## Mục tiêu

`main` là Integrated Lab Portal. Feature final phải **kế thừa UI shell**, không copy layout/topbar/theme/search/evidence renderer sang module riêng.

## Cấu trúc

```text
resources/views/layouts/lab-portal.blade.php
        │
        ├── resources/css/app.css
        │      └── core/
        │          ├── tokens.css
        │          ├── base.css
        │          ├── layout.css
        │          ├── components.css
        │          └── responsive.css
        │
        └── resources/js/app.js
               ├── core/layout.js
               ├── core/http.js
               ├── core/evidence.js
               ├── core/feature-loader.js
               └── runners/*
```

## Extension points

Blade layout cung cấp:

- `@yield('title')`
- `@yield('description')`
- `@yield('body-class')`
- `@yield('breadcrumbs')`
- `@yield('content')`
- `@stack('head')`
- `@stack('styles')`
- `@stack('scripts')`

Intermediate feature có thể thêm:

```text
resources/views/labs/intermediate/features/<key>.blade.php
resources/css/features/<key>.css
resources/js/features/<key>.js
```

`feature-loader.js` dùng `import.meta.glob` để auto-load asset theo `data-intermediate-lab="<key>"`.

## Quy tắc CSS

1. Shared component chỉ dùng token (`--panel`, `--line`, `--ink`, `--muted`...), không hard-code màu theo light theme.
2. Feature CSS phải scope theo feature root hoặc class riêng.
3. Không override `.topbar`, `.shell`, `.lab-sidebar` từ feature CSS.
4. Mobile layout phải được kiểm tra ở tối thiểu 560px / 800px / 980px.
5. Theme `system/light/dark` do shared layout quản lý; feature không tự lưu theme riêng.

## Quy tắc JavaScript

1. Shared runner chịu trách nhiệm POST/CSRF/evidence/error rendering.
2. Feature JS chỉ xử lý interaction thật sự riêng của feature.
3. Không duplicate `fetch` wrapper hoặc CSRF logic ở từng feature.
4. Event `lab:result` và `lab:reset` là extension hook cho feature-specific visualization.
5. JS không quyết định business invariant.

## Merge final branch vào main

Không merge toàn branch history. Chỉ đưa final module theo merge contract:

```text
app/Labs/Intermediate/<Feature>Lab.php
config/lab-<feature>.php
database/migrations/...                  # nếu feature-owned state
tests/Feature/Intermediate/...
docs/intermediate/<feature>/...
resources/views/labs/intermediate/features/<feature>.blade.php   # optional
resources/css/features/<feature>.css                              # optional
resources/js/features/<feature>.js                               # optional
```

Nếu module cần sửa `layouts.lab-portal`, `routes/web.php` hoặc `app.js`, PR phải giải thích vì sao shared extension point hiện tại không đủ.
