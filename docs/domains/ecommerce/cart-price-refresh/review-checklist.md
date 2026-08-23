# Review checklist — Cart Price Refresh

- [ ] Invariant `Checkout phải dùng snapshot giá đã được xác nhận, không tin giá client` được test.
- [ ] Không trust client cho authorization/money/state.
- [ ] Constraint/index phù hợp ownership.
- [ ] Retry/idempotency boundary rõ.
- [ ] View/CSS/JS không chứa business invariant.
- [ ] Secret/PII không log hoặc render.
- [ ] Failure evidence đủ debug.
