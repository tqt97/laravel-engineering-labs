# Review checklist — Patient Consent Version

- [ ] Invariant `Consent phải gắn exact document version và timestamp` được test.
- [ ] Không trust client cho authorization/money/state.
- [ ] Constraint/index phù hợp ownership.
- [ ] Retry/idempotency boundary rõ.
- [ ] View/CSS/JS không chứa business invariant.
- [ ] Secret/PII không log hoặc render.
- [ ] Failure evidence đủ debug.
