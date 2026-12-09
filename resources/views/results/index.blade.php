@extends('layouts.app')

@section('title', 'Нәтижелерім')

@section('content')
<h2 class="mb-4">Менің нәтижелерім</h2>
@if($assessments->isEmpty())
    <div class="card p-5 text-center text-secondary">Әзірге нәтиже жоқ. <a href="{{ route('tests.index') }}">Сауалнамадан өтіңіз.</a></div>
@else
    <div class="card p-3 mb-4">
        <h6>Тұрақтылық индексінің динамикасы</h6>
        <div style="height: 240px"><canvas id="trend"></canvas></div>
    </div>
    <div class="card">
        <table class="table align-middle mb-0">
            <thead><tr><th>Күні</th><th>Сауалнама</th><th>Индекс</th><th>Деңгейі</th><th></th></tr></thead>
            <tbody>
            @foreach($assessments as $a)
                <tr>
                    <td>{{ $a->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $a->test->title }}</td>
                    <td class="fw-bold">{{ $a->resilience_index }}</td>
                    <td>@include('partials.level', ['level' => $a->level])</td>
                    <td><a href="{{ route('results.show', $a) }}" class="btn btn-outline-light btn-sm">Толығырақ</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.color = '#b3bcab'; Chart.defaults.borderColor = '#2a3326';
    const el = document.getElementById('trend');
    if (el) new Chart(el, {
        type: 'line',
        data: { labels: @json($chartLabels), datasets: [{ label: 'Индекс', data: @json($chartData), borderColor: '#a9e34b', backgroundColor: 'rgba(169,227,75,.15)', fill: true, tension: .3 }] },
        options: { maintainAspectRatio: false, scales: { y: { min: 0, max: 100 } }, plugins: { legend: { display: false } } }
    });
</script>
@endpush
