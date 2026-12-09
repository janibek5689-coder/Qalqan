@extends('layouts.admin')

@section('title', 'Санаттар')

@section('admin')
<h3 class="mb-3">Материал санаттары</h3>
<form method="POST" action="{{ route('admin.categories.store') }}" class="card p-3 mb-3">@csrf
    <div class="row g-2"><div class="col-md-5"><input name="name" class="form-control" placeholder="Санат атауы" required></div><div class="col-md-4"><input name="icon" class="form-control" placeholder="Белгіше, мыс: bi-lungs"></div><div class="col-md-3"><button class="btn btn-accent w-100">Қосу</button></div></div>
</form>
<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th></th><th style="width: 60%">Атауы / белгіше</th><th>Материалдар</th><th></th></tr></thead>
        <tbody>
        @foreach($categories as $c)
            <tr>
                <td><i class="bi {{ $c->icon }} fs-4" style="color: var(--q-accent)"></i></td>
                <td><form method="POST" action="{{ route('admin.categories.update', $c) }}" class="d-flex gap-2">@csrf @method('PUT')
                    <input name="name" value="{{ $c->name }}" class="form-control form-control-sm"><input name="icon" value="{{ $c->icon }}" class="form-control form-control-sm" style="max-width: 160px"><button class="btn btn-outline-light btn-sm"><i class="bi bi-check-lg"></i></button></form></td>
                <td>{{ $c->materials_count }}</td>
                <td><form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Санатты жою керек пе?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
