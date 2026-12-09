@foreach(['success' => ['success', 'check-circle'], 'warning' => ['warning', 'exclamation-circle'], 'error' => ['danger', 'x-octagon']] as $key => [$color, $icon])
    @if(session($key))
        <div class="alert alert-{{ $color }} alert-dismissible fade show"><i class="bi bi-{{ $icon }}"></i> {{ session($key) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
@endforeach
@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
