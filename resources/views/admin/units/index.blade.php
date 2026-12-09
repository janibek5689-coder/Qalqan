@extends('layouts.admin')

@section('title', 'Бөлімшелер')

@section('admin')
<h3 class="mb-3">Бөлімшелер</h3>
<form method="POST" action="{{ route('admin.units.store') }}" class="card p-3 mb-3">@csrf
    <div class="row g-2"><div class="col-md-5"><input name="name" class="form-control" placeholder="Бөлімше атауы" required></div><div class="col-md-5"><input name="commander" class="form-control" placeholder="Командир"></div><div class="col-md-2"><button class="btn btn-accent w-100">Қосу</button></div></div>
</form>
<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th style="width: 55%">Атауы / командир</th><th>Қызметкерлер</th><th>Орташа индекс</th><th></th></tr></thead>
        <tbody>
        @foreach($units as $u)
            <tr>
                <td><form method="POST" action="{{ route('admin.units.update', $u) }}" class="d-flex gap-2">@csrf @method('PUT')
                    <input name="name" value="{{ $u->name }}" class="form-control form-control-sm"><input name="commander" value="{{ $u->commander }}" class="form-control form-control-sm"><button class="btn btn-outline-light btn-sm"><i class="bi bi-check-lg"></i></button></form></td>
                <td>{{ $u->users_count }}</td>
                <td>{{ $u->assessments_avg_resilience_index ? (int) round($u->assessments_avg_resilience_index) : '—' }}</td>
                <td><form method="POST" action="{{ route('admin.units.destroy', $u) }}" onsubmit="return confirm('Бөлімшені жою керек пе?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
