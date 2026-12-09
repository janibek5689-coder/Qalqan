@if($user->avatarUrl())
    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="avatar {{ $class ?? '' }}">
@else
    <span class="avatar {{ $class ?? '' }}">{{ $user->initials() }}</span>
@endif
