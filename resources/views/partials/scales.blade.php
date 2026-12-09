@foreach($scales as $key => $label)
    @php $score = $scores[$key] ?? null; @endphp
    @if($score !== null)
        <div class="mb-2">
            <div class="d-flex justify-content-between small"><span>{{ $label }}</span><span class="fw-semibold">{{ $score }}%</span></div>
            <div class="progress" style="height: 10px">
                <div class="progress-bar bg-{{ $score >= 75 ? 'success' : ($score >= 50 ? 'warning' : 'danger') }}" style="width: {{ $score }}%"></div>
            </div>
        </div>
    @endif
@endforeach
