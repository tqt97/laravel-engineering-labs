<div class="domain-exec-card">
    <h3>Cross-capability evidence model</h3>
    <ol><li>Persist message</li><li>Append room event</li><li>Update room projection</li><li>Push to connected clients</li></ol>
    <p><strong>Invariant:</strong> Một client_message_id chỉ tạo một message; room sequence tăng đơn điệu; duplicate/out-of-order không làm projection lùi; push retry không nhân đôi message.</p>
    <p>Quan sát 4 lớp state: aggregate → outbox → projection → external attempt/reconciliation.</p>
</div>
