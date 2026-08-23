<div class="domain-exec-card">
    <h3>Cross-capability evidence model</h3>
    <ol><li>Validate transfer</li><li>Append transfer state</li><li>Project account movement</li><li>Submit bank instruction</li></ol>
    <p><strong>Invariant:</strong> Mỗi transfer reference chỉ được ghi nhận một lần; tiền dùng integer minor units; ledger/projection không lùi version; bank timeout phải reconcile thay vì charge lại mù quáng.</p>
    <p>Quan sát 4 lớp state: aggregate → outbox → projection → external attempt/reconciliation.</p>
</div>
