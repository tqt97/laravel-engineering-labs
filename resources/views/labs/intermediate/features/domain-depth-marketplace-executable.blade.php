<div class="domain-exec-card">
    <h3>Cross-capability evidence model</h3>
    <ol><li>Capture marketplace order</li><li>Calculate commission</li><li>Credit seller payable</li><li>Dispatch payout</li></ol>
    <p><strong>Invariant:</strong> Gross = seller payable + commission; settlement và payout dùng business identity bất biến; retry không double-credit seller hoặc double-pay.</p>
    <p>Quan sát 4 lớp state: aggregate → outbox → projection → external attempt/reconciliation.</p>
</div>
