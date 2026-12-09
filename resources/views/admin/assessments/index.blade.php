@extends('layouts.admin')

@section('title', 'Нәтижелер')

@section('admin')
<h3 class="mb-3">Бағалау нәтижелері</h3>
<form method="GET" class="card p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Қызметкердің аты-жөні"></div>
        <div class="col-md-3"><select name="unit" class="form-select"><option value="">Барлық бөлімше</option>@foreach($units as $u)<option value="{{ $u->id }}" @selected(request('unit') == $u->id)>{{ $u->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><select name="level" class="form-select"><option value="">Кез келген деңгей</option>@foreach(\App\Models\Assessment::LEVELS as $k => [$l])<option value="{{ $k }}" @selected(request('level') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="col-md-2"><select name="status" class="form-select"><option value="">Кез келген мәртебе</option>@foreach(\App\Models\Assessment::STATUSES as $k => $l)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>@endforeach</select></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-accent flex-fill">Сүзу</button><a href="{{ route('admin.assessments.index') }}" class="btn btn-outline-secondary">✕</a></div>
        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="attention" value="1" id="att" @checked(request('attention'))><label class="form-check-label small" for="att">Тек назар аудару қажет нәтижелер</label></div></div>
    </div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Күні</th><th>Қызметкер</th><th>Бөлімше</th><th>Сауалнама</th><th>Индекс</th><th>Деңгейі</th><th>Ескерту</th><th>Мәртебе</th><th></th></tr></thead>
            <tbody>
            @forelse($assessments as $a)
                <tr>
                    <td class="small text-nowrap">{{ $a->created_at->format('d.m.Y') }}</td>
                    <td><div class="d-flex align-items-center gap-2">@include('partials.avatar', ['user' => $a->user])<span>{{ $a->user->name }}<div class="small text-secondary">{{ $a->user->rank }}</div></span></div></td>
                    <td class="small">{{ $a->user->unit->name ?? '—' }}</td>
                    <td class="small">{{ $a->test->title }}</td>
                    <td class="fw-bold">{{ $a->resilience_index }}</td>
                    <td>@include('partials.level', ['level' => $a->level])</td>
                    <td>@if($a->needs_attention)<i class="bi bi-exclamation-triangle-fill text-warning" title="{{ implode('; ', $a->flags ?? []) }}"></i>@endif</td>
                    <td><span class="badge {{ $a->status === 'new' ? 'text-bg-primary' : 'text-bg-secondary' }}">{{ \App\Models\Assessment::STATUSES[$a->status] }}</span></td>
                    <td><a href="{{ route('admin.assessments.show', $a) }}" class="btn btn-outline-light btn-sm">Ашу</a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-secondary py-4">Нәтиже табылмады.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $assessments->links() }}</div>
@endsection
