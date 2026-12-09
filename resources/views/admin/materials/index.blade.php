@extends('layouts.admin')

@section('title', 'Материалдар')

@section('admin')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Материалдар каталогы</h3>
    <a href="{{ route('admin.materials.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Материал қосу</a>
</div>
<form method="GET" class="d-flex gap-2 mb-3">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Тақырып бойынша іздеу">
    <select name="category" class="form-select" style="max-width: 280px"><option value="">Барлық санат</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select>
    <button class="btn btn-outline-light">Сүзу</button>
</form>
<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th>Сурет</th><th>Тақырып</th><th>Санат</th><th>Күйі</th><th>Күні</th><th></th></tr></thead>
        <tbody>
        @forelse($materials as $m)
            <tr>
                <td><img src="{{ $m->imageUrl() }}" style="width: 96px; height: 60px; object-fit: cover; border-radius: .4rem" alt=""></td>
                <td>{{ $m->title }}<div class="small text-secondary">{{ \Illuminate\Support\Str::limit($m->summary, 70) }}</div></td>
                <td class="small">{{ $m->category->name }}</td>
                <td>{!! $m->is_published ? '<span class="badge text-bg-success">Жарияланған</span>' : '<span class="badge text-bg-secondary">Жоба</span>' !!}</td>
                <td class="small">{{ $m->created_at->format('d.m.Y') }}</td>
                <td class="text-nowrap">
                    <a href="{{ route('admin.materials.show', $m) }}" class="btn btn-outline-info btn-sm" title="Көру"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('admin.materials.edit', $m) }}" class="btn btn-outline-light btn-sm" title="Өңдеу"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="{{ route('admin.materials.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Материалды жою керек пе?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm" title="Жою"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-secondary py-4">Материал жоқ.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $materials->links() }}</div>
@endsection
