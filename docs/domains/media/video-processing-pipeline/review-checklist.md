# Review checklist — Video Processing Pipeline

- [ ] Invariant `Mỗi rendition idempotent và trạng thái tổng hợp phản ánh partial failure` được test.
- [ ] Không trust client cho authorization/money/state.
- [ ] Constraint/index phù hợp ownership.
- [ ] Retry/idempotency boundary rõ.
- [ ] View/CSS/JS không chứa business invariant.
- [ ] Secret/PII không log hoặc render.
- [ ] Failure evidence đủ debug.
