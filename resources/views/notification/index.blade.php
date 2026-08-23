@extends('layouts.lab')
@section('title','Notification · partial-failure')
@section('phase','partial-failure')
@push('styles')@vite('resources/css/features/notification.css')@endpush
@section('content')
<div class="feature-notification" data-feature="notification"><header class="hero"><div><div class="eyebrow">Laravel 13 · Curriculum branch</div><h1>Notification</h1><p class="lead">Phase <strong>partial-failure</strong>. Đọc branch như snapshot của requirement hiện tại; không kéo abstraction từ phase sau về sớm.</p></div><span class="pill">feat/notification/partial-failure</span></header><section class="grid grid-3"><article class="card"><h3>Phase</h3><p>partial-failure</p></article><article class="card"><h3>Config</h3><p><code>config/notification.php</code></p></article><article class="card"><h3>Database</h3><p>Đọc database guide của feature để biết persistence boundary.</p></article></section><section class="section card feature-panel"><h2>Runtime flow</h2><div class="flow"><span>Browser</span><i>→</i><span>Route</span><i>→</i><span>Controller</span><i>→</i><span>Application / Domain</span><i>→</i><span>DB / IO</span></div></section><section class="section card"><h2>Training surface</h2><p class="muted">Không đặt business rule trong JavaScript. Nút dưới chỉ xác minh asset/view wiring.</p><button class="button" type="button" data-feature-run data-lab-focus>Kiểm tra surface</button><pre class="code" data-feature-result>Chưa chạy.</pre></section></div>
@endsection
@push('scripts')@vite('resources/js/features/notification.js')@endpush
