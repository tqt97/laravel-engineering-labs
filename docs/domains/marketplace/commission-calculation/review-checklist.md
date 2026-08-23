# Review checklist — Marketplace Commission

- [ ] Invariant `Commission snapshot phải deterministic tại order time` được test.
- [ ] Không trust client cho authorization/money/state.
- [ ] Constraint/index phù hợp ownership.
- [ ] Retry/idempotency boundary rõ.
- [ ] View/CSS/JS không chứa business invariant.
- [ ] Secret/PII không log hoặc render.
- [ ] Failure evidence đủ debug.
