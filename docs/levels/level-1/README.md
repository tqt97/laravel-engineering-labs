# Level 1 — Cơ bản, dễ demo

- [Hồ sơ + avatar](ho-so-plus-avatar/README.md) — cập nhật profile/file đồng bộ — **Form Request, storage, transaction boundary**
- [Sổ địa chỉ](so-ia-chi/README.md) — default address chỉ có một — **aggregate rule, unique/default invariant**
- [Wishlist](wishlist/README.md) — tránh duplicate favorite — **composite unique, toggle command**
- [Recently viewed](recently-viewed/README.md) — giới hạn N item/user — **ordered set, retention**
- [Contact form anti-spam](contact-form-anti-spam/README.md) — double-submit/bot — **throttle, honeypot, idempotency**
- [Draft/Publish bài viết](draft-publish-bai-viet/README.md) — draft không public — **State, policy, scheduled publish**
- [Tagging bài viết](tagging-bai-viet/README.md) — duplicate pivot/tag normalization — **many-to-many, unique pivot**
- [Category tree](category-tree/README.md) — parent/child/cycle — **tree invariant, recursive query**
- [User locale](user-locale/README.md) — fallback locale — **Strategy/config fallback**
- [Maintenance banner](maintenance-banner/README.md) — schedule + audience — **Feature flag, time window**
- [Download one-time token](download-one-time-token/README.md) — link chỉ dùng một lần — **signed token, expiry, consume-once**
- [Referral code](referral-code/README.md) — unique code + attribution — **unique identity, immutable attribution**
