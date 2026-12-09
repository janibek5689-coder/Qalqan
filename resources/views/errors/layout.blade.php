@extends('layouts.app')

@section('title', $code)

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-5">
        <div class="card p-5 text-center">
            <i class="bi {{ $icon }} display-3" style="color: var(--q-accent)"></i>
            <div class="display-5 fw-bold mt-2">{{ $code }}</div>
            <h4 class="mt-2">{{ $title }}</h4>
            <div class="mt-4"><a href="{{ route('home') }}" class="btn btn-accent">Басты бетке</a></div>
        </div>
    </div>
</div>
@endsection
