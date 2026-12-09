@extends('layouts.app')

@section('container', 'container-fluid px-lg-4')

@section('content')
<div class="row g-4">
    <aside class="col-lg-2">
        <div class="card p-2 admin-sidebar">
            <div class="small text-secondary px-2 pt-1 pb-2">ПСИХОЛОГ ПАНЕЛІ</div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Статистика</a>
                <a class="nav-link {{ request()->routeIs('admin.assessments.*') ? 'active' : '' }}" href="{{ route('admin.assessments.index') }}"><i class="bi bi-clipboard2-data"></i> Нәтижелер</a>
                <a class="nav-link {{ request()->routeIs('admin.tests.*') ? 'active' : '' }}" href="{{ route('admin.tests.index') }}"><i class="bi bi-ui-checks"></i> Сауалнамалар</a>
                <a class="nav-link {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}" href="{{ route('admin.questions.index') }}"><i class="bi bi-question-square"></i> Сұрақтар банкі</a>
                <div class="small text-secondary px-2 pt-3 pb-1">КАТАЛОГ</div>
                <a class="nav-link {{ request()->routeIs('admin.materials.*') ? 'active' : '' }}" href="{{ route('admin.materials.index') }}"><i class="bi bi-collection"></i> Материалдар</a>
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags"></i> Санаттар</a>
                <div class="small text-secondary px-2 pt-3 pb-1">ҚҰРЫЛЫМ</div>
                <a class="nav-link {{ request()->routeIs('admin.units.*') ? 'active' : '' }}" href="{{ route('admin.units.index') }}"><i class="bi bi-diagram-3"></i> Бөлімшелер</a>
            </nav>
        </div>
    </aside>
    <section class="col-lg-10">@yield('admin')</section>
</div>
@endsection
