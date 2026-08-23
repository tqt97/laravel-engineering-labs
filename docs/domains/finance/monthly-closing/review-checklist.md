# Review checklist — Monthly Accounting Close

- [ ] Invariant `Không mutate kỳ đã close; correction đi kỳ mở bằng adjustment` được test.
- [ ] Không trust client cho authorization/money/state.
- [ ] Constraint/index phù hợp ownership.
- [ ] Retry/idempotency boundary rõ.
- [ ] View/CSS/JS không chứa business invariant.
- [ ] Secret/PII không log hoặc render.
- [ ] Failure evidence đủ debug.
