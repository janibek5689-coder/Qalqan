@extends('layouts.admin')

@section('title', $material->title)

@section('admin')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ $material->title }}</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.materials.edit', $material) }}" class="btn btn-accent"><i class="bi bi-pencil"></i> Өңдеу</a>
        <form method="POST" action="{{ route('admin.materials.destroy', $material) }}" onsubmit="return confirm('Материалды жою керек пе?')">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Жою</button></form>
        <a href="{{ route('admin.materials.index') }}" class="btn btn-outline-secondary">← Тізімге</a>
    </div>
</div>
<div class="row g-3">
    <div class="col-xl-8">
        <div class="card p-4">
            <img src="{{ $material->imageUrl() }}" class="cover mb-3" alt="">
            <p class="lead">{{ $material->summary }}</p>
            <div class="material-body">@foreach(preg_split('/\n\s*\n/', $material->body) as $p)<p>{!! nl2br(e($p)) !!}</p>@endforeach</div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card p-4">
            <table class="table table-sm mb-0">
                <tr><th class="text-secondary fw-normal">Санат</th><td>{{ $material->category->name }}</td></tr>
                <tr><th class="text-secondary fw-normal">Шкала</th><td>{{ $material->scale ? $scales[$material->scale] : '—' }}</td></tr>
                <tr><th class="text-secondary fw-normal">Оқу уақыты</th><td>{{ $material->read_minutes }} мин</td></tr>
                <tr><th class="text-secondary fw-normal">Күйі</th><td>{{ $material->is_published ? 'Жарияланған' : 'Жоба' }}</td></tr>
                <tr><th class="text-secondary fw-normal">Авторы</th><td>{{ $material->author->name }}</td></tr>
                <tr><th class="text-secondary fw-normal">Қосылған</th><td>{{ $material->created_at->format('d.m.Y H:i') }}</td></tr>
                <tr><th class="text-secondary fw-normal">Жаңартылған</th><td>{{ $material->updated_at->format('d.m.Y H:i') }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
