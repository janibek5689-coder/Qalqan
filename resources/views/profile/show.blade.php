@extends('layouts.app')

@section('title', 'Профиль')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card p-4 text-center">
            <div class="d-flex justify-content-center mb-3">@include('partials.avatar', ['user' => $user, 'class' => 'avatar-lg'])</div>
            <h4 class="mb-0">{{ $user->name }}</h4>
            <div class="text-secondary">{{ $user->rank }}</div>
            <div class="text-secondary small mb-3">{{ $user->unit->name ?? '—' }}</div>
            <a href="{{ route('profile.edit') }}" class="btn btn-accent"><i class="bi bi-pencil"></i> Профильді өңдеу</a>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card p-4 mb-3">
            <h6>Мәліметтер</h6>
            <table class="table mb-0">
                <tr><th class="text-secondary fw-normal" style="width: 35%">Email</th><td>{{ $user->email }}</td></tr>
                <tr><th class="text-secondary fw-normal">Әскери атағы</th><td>{{ $user->rank }}</td></tr>
                <tr><th class="text-secondary fw-normal">Бөлімше</th><td>{{ $user->unit->name ?? '—' }}</td></tr>
                <tr><th class="text-secondary fw-normal">Рөлі</th><td>{{ $user->isAdmin() ? 'Әскери психолог' : 'Әскери қызметкер' }}</td></tr>
                <tr><th class="text-secondary fw-normal">Тіркелген күні</th><td>{{ $user->created_at->format('d.m.Y') }}</td></tr>
            </table>
        </div>
        @unless($user->isAdmin())
        <div class="row g-3">
            <div class="col-md-4"><div class="card p-3 stat-card"><div class="value">{{ $stats['count'] }}</div><div class="small text-secondary">Тапсырылған сауалнама</div></div></div>
            <div class="col-md-4"><div class="card p-3 stat-card"><div class="value">{{ $stats['avg'] }}</div><div class="small text-secondary">Орташа индекс</div></div></div>
            <div class="col-md-4"><div class="card p-3 stat-card"><div class="value">@if($stats['last'])@include('partials.level', ['level' => $stats['last']->level])@else — @endif</div><div class="small text-secondary">Соңғы деңгей</div></div></div>
        </div>
        @endunless
    </div>
</div>
@endsection
