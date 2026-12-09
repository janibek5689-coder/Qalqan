@extends('layouts.admin')

@section('title', 'Нәтиже №'.$assessment->id)

@section('admin')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Нәтиже №{{ $assessment->id }}</h3>
    <a href="{{ route('admin.assessments.index') }}" class="btn btn-outline-secondary btn-sm">← Тізімге</a>
</div>
<div class="row g-3">
    <div class="col-xl-4">
        <div class="card p-4 mb-3">
            <div class="d-flex align-items-center gap-3 mb-3">@include('partials.avatar', ['user' => $assessment->user, 'class' => 'avatar-lg'])
                <div><h5 class="mb-0">{{ $assessment->user->name }}</h5><div class="text-secondary small">{{ $assessment->user->rank }} · {{ $assessment->user->unit->name ?? '—' }}</div></div></div>
            <div class="d-flex justify-content-between align-items-end">
                <div><div class="text-secondary small">{{ $assessment->test->title }}</div><div class="small">{{ $assessment->created_at->format('d.m.Y H:i') }}</div></div>
                <div class="text-end"><div class="display-5 fw-bold" style="color: var(--q-accent)">{{ $assessment->resilience_index }}</div>@include('partials.level', ['level' => $assessment->level])</div>
            </div>
        </div>
        <div class="card p-4 mb-3"><h6>Шкалалар</h6>@include('partials.scales', ['scores' => $assessment->scale_scores])</div>
        <form method="POST" action="{{ route('admin.assessments.update', $assessment) }}" class="card p-4">
            @csrf
            @method('PATCH')
            <h6>Психолог қорытындысы</h6>
            <textarea name="psychologist_note" rows="4" class="form-control mb-2" placeholder="Қорытынды, ұсынылған шаралар...">{{ old('psychologist_note', $assessment->psychologist_note) }}</textarea>
            <select name="status" class="form-select mb-2">@foreach(\App\Models\Assessment::STATUSES as $k => $l)<option value="{{ $k }}" @selected($assessment->status === $k)>{{ $l }}</option>@endforeach</select>
            <button class="btn btn-accent">Сақтау</button>
        </form>
    </div>
    <div class="col-xl-8">
        @if($assessment->flags)
            <div class="alert alert-warning"><div class="fw-semibold"><i class="bi bi-exclamation-triangle"></i> Жүйе ескертулері</div><ul class="mb-0">@foreach($assessment->flags as $f)<li>{{ $f }}</li>@endforeach</ul></div>
        @endif
        <div class="card p-3 mb-3"><h6>Қызметкердің индекс динамикасы</h6><div style="height: 200px"><canvas id="history"></canvas></div></div>
        <div class="card p-3 mb-3"><h6>Ұсынымдар</h6><ul class="mb-0">@foreach($assessment->recommendations ?? [] as $r)<li>{{ $r }}</li>@endforeach</ul></div>
        <div class="card">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Сұрақ</th><th>Шкала</th><th>Жауап</th></tr></thead>
                <tbody>
                @foreach($assessment->answers as $ans)
                    <tr>
                        <td class="small">{{ $ans->question->text }} @if($ans->question->reverse)<span class="badge text-bg-dark border">кері</span>@endif @if($ans->question->critical)<span class="badge text-bg-dark border border-danger">сыни</span>@endif</td>
                        <td class="small text-secondary">{{ $scales[$ans->question->scale] }}</td>
                        <td class="small text-nowrap">{{ $ans->value }} — {{ $options[$ans->value] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.color = '#b3bcab'; Chart.defaults.borderColor = '#2a3326';
    new Chart(document.getElementById('history'), {
        type: 'line',
        data: { labels: @json($history->map(fn ($h) => $h->created_at->format('d.m'))), datasets: [{ data: @json($history->pluck('resilience_index')), borderColor: '#a9e34b', backgroundColor: 'rgba(169,227,75,.15)', fill: true, tension: .3 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { min: 0, max: 100 } } }
    });
</script>
@endpush
