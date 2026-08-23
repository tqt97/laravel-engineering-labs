@extends('layouts.lab-portal')
@section('title', $lab->title().' · Laravel Engineering Lab')
@section('content')
<div class="lab-detail-layout">
    <aside class="lab-sidebar">
        <a class="back-link" href="{{ route('labs.portal') }}">← Tất cả lab</a>
        <input type="search" data-sidebar-search placeholder="Lọc lab...">
        <nav>
            @foreach($allLabs as $item)
                <a data-sidebar-item class="{{ $item->key() === $lab->key() ? 'active' : '' }}" href="{{ route('labs.intermediate.show', $item->key()) }}">{{ $item->title() }}</a>
            @endforeach
        </nav>
    </aside>
    <article class="lab-workbench" data-intermediate-lab="{{ $lab->key() }}">
        <header class="hero compact">
            @php($detailLevelClass = str_starts_with($lab->category(), 'Level ') ? ' level-pill level-'.substr($lab->category(), 6, 1) : '')
            <span class="eyebrow{{ $detailLevelClass }}">{{ $lab->category() }} · Executable Lab</span>
            <h1>{{ $lab->title() }}</h1>
            <p>{{ $lab->summary() }}</p>
        </header>
        <div class="concept-grid">
            <section><span class="eyebrow">Bài toán</span><p>{{ $lab->problem() }}</p></section>
            <section><span class="eyebrow">Invariant</span><p>{{ $lab->invariant() }}</p></section>
        </div>
        <section class="lab-panel">
            <div class="panel-head"><div><span class="eyebrow">Scenario runner</span><h2>Chạy và quan sát evidence</h2></div><span class="status-pill">{{ $lab->key() }}</span></div>
            <form class="controls lab-form" data-lab-form>
                @foreach($lab->controls() as $control)
                    <label class="control-field">
                        <span>{{ $control['label'] }}</span>
                        @if(($control['type'] ?? 'text') === 'select')
                            <select name="{{ $control['name'] }}">
                                @foreach($control['options'] as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                            </select>
                        @else
                            <input type="{{ $control['type'] ?? 'text' }}" name="{{ $control['name'] }}" value="{{ $control['value'] ?? '' }}" @if(isset($control['min'])) min="{{ $control['min'] }}" @endif @if(isset($control['max'])) max="{{ $control['max'] }}" @endif>
                        @endif
                    </label>
                @endforeach
                <div class="control-buttons"><button type="submit">Run scenario</button><button class="secondary" type="button" data-lab-reset>Reset</button></div>
            </form>
            <div class="metrics" data-lab-metrics></div>
            <div class="evidence" data-lab-evidence></div>
        </section>
        @if(view()->exists('labs.intermediate.features.'.$lab->key()))
            <section class="lab-extension">
                @include('labs.intermediate.features.'.$lab->key(), ['lab' => $lab])
            </section>
        @endif
        <section class="implementation-links">
            <span class="eyebrow">Tài liệu</span>
            @php
                if (str_starts_with($lab->category(), 'Level ')) {
                    $docPath = 'docs/levels/level-'.substr($lab->category(), 6, 1).'/'.$lab->key().'/README.md';
                } elseif (str_starts_with($lab->category(), 'Domain · ')) {
                    $parts = explode(' · ', $lab->category());
                    $docPath = 'docs/domains/'.\Illuminate\Support\Str::slug($parts[1]).'/'.$lab->key().'/README.md';
                } else {
                    $docPath = 'docs/intermediate/'.$lab->key().'/README.md';
                }
            @endphp
            <p>Đọc <code>{{ $docPath }}</code> để xem flow, UML, database, cách chạy, branch map và trade-off.</p>
        </section>
    </article>
</div>
@endsection
