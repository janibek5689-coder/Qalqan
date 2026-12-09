@extends('layouts.admin')

@section('title', 'Статистика')

@section('admin')
<h3 class="mb-1">Психологиялық тұрақтылық статистикасы</h3>
<p class="text-secondary small mb-4">Көрсеткіштер әр қызметкердің соңғы нәтижесі бойынша есептеледі.</p>

<div class="row g-3 mb-4">
    @foreach([
        ['Әскери қызметкерлер', $stats['servicemen'], 'bi-people', 'primary'],
        ['Барлық бағалау', $stats['assessments'], 'bi-clipboard2-data', 'info'],
        ['Орташа индекс', $stats['avg_index'], 'bi-speedometer', 'success'],
        ['Төмен деңгей', $stats['low'], 'bi-arrow-down-circle', 'danger'],
        ['Назар аудару қажет', $stats['attention'], 'bi-exclamation-triangle', 'warning'],
        ['Соңғы 30 күнде', $stats['month'], 'bi-calendar-check', 'secondary'],
    ] as [$label, $value, $icon, $color])
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card stat-card p-3 h-100"><div class="text-{{ $color }}"><i class="bi {{ $icon }} fs-4"></i></div><div class="value">{{ $value }}</div><div class="small text-secondary">{{ $label }}</div></div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-7"><div class="card p-3 h-100"><h6>Бөлімшелер бойынша орташа индекс</h6><div style="height: 260px"><canvas id="unitsChart"></canvas></div></div></div>
    <div class="col-xl-5"><div class="card p-3 h-100"><h6>Деңгейлер бойынша бөліну</h6><div style="height: 260px"><canvas id="levelsChart"></canvas></div></div></div>
</div>
<div class="row g-3">
    <div class="col-xl-4"><div class="card p-3 h-100"><h6>Шкалалар бойынша орташа балл</h6><div style="height: 280px"><canvas id="scalesChart"></canvas></div></div></div>
    <div class="col-xl-4"><div class="card p-3 h-100"><h6>Соңғы 8 апта: орташа индекс</h6><div style="height: 280px"><canvas id="weeksChart"></canvas></div></div></div>
    <div class="col-xl-4">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between"><h6>Назар аудару қажет</h6><a href="{{ route('admin.assessments.index', ['attention' => 1, 'status' => 'new']) }}" class="small">Барлығы →</a></div>
            @forelse($attention as $a)
                <a href="{{ route('admin.assessments.show', $a) }}" class="d-flex justify-content-between align-items-center border-bottom border-secondary-subtle py-2 text-decoration-none text-light small">
                    <span>{{ $a->user->name }}<br><span class="text-secondary">{{ $a->user->unit->name ?? '' }}</span></span>
                    @include('partials.level', ['level' => $a->level, 'index' => $a->resilience_index])
                </a>
            @empty
                <div class="text-secondary small">Жаңа ескертулер жоқ.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.color = '#b3bcab';
    Chart.defaults.borderColor = '#2a3326';
    const opts = { maintainAspectRatio: false };

    new Chart(document.getElementById('unitsChart'), {
        type: 'bar',
        data: { labels: @json($unitLabels), datasets: [{ label: 'Орташа индекс', data: @json($unitData), backgroundColor: '#a9e34b' }] },
        options: { ...opts, plugins: { legend: { display: false } }, scales: { y: { min: 0, max: 100 } } }
    });
    new Chart(document.getElementById('levelsChart'), {
        type: 'doughnut',
        data: { labels: @json($levelLabels), datasets: [{ data: @json($levelData), backgroundColor: ['#40c057', '#fab005', '#fa5252'] }] },
        options: { ...opts, plugins: { legend: { position: 'bottom' } } }
    });
    new Chart(document.getElementById('scalesChart'), {
        type: 'radar',
        data: { labels: @json($scaleLabels), datasets: [{ label: 'Орташа балл, %', data: @json($scaleData), borderColor: '#a9e34b', backgroundColor: 'rgba(169,227,75,.2)' }] },
        options: { ...opts, scales: { r: { min: 0, max: 100, grid: { color: '#2a3326' }, angleLines: { color: '#2a3326' }, pointLabels: { font: { size: 10 } } } }, plugins: { legend: { display: false } } }
    });
    new Chart(document.getElementById('weeksChart'), {
        type: 'line',
        data: { labels: @json($weekLabels), datasets: [{ label: 'Орташа индекс', data: @json($weekData), borderColor: '#74c0fc', backgroundColor: 'rgba(116,192,252,.15)', fill: true, tension: .3, spanGaps: true }] },
        options: { ...opts, plugins: { legend: { display: false } }, scales: { y: { min: 0, max: 100 } } }
    });
</script>
@endpush
