@props(['title','guest'=>false])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Strata</title>
    <link rel="icon" href="{{ asset('strata.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
@if ($guest)
    {{ $slot }}
@else
    <header>
        <div class="wrap bar">
            <a href="{{ route('dashboard') }}"><x-logo /></a>
            <nav>
                @foreach ([['dashboard','layout-dashboard','Dashboard'],['sales.index','shopping-bag','Sales'],['brands.index','tags','Brands'],['graphs','chart-no-axes-combined','Graph generator']] as [$route,$icon,$label])
                    <a href="{{ route($route) }}" @if(request()->routeIs(explode('.',$route)[0].'*') || request()->routeIs($route)) aria-current="page" @endif>
                        <i data-lucide="{{ $icon }}"></i>{{ $label }}
                    </a>
                @endforeach
            </nav>
            <details class="account">
                <summary>
                    <span class="avatar">{{ str(auth()->user()->name)->initials() }}</span>
                    <span>{{ auth()->user()->name }}</span>
                    <i data-lucide="chevron-down"></i>
                </summary>
                <form action="{{ route('logout') }}" class="panel" method="post">
                    @csrf
                    <small>{{ auth()->user()->email }}</small>
                    <button class="btn"><i data-lucide="log-out"></i>Sign out</button>
                </form>
            </details>
        </div>
    </header>
    <main class="wrap content">
        @if(session('status'))
            <div class="notice" role="status"><i data-lucide="circle-check"></i>{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="notice error" role="alert">{{ $errors->first() }}</div>
        @endif
        {{ $slot }}
    </main>
    <dialog id="confirm-delete" class="panel">
        <form method="dialog" class="stack">
            <h2>Confirm deletion</h2>
            <p></p>
            <div class="actions"><button class="btn" value="cancel" autofocus>Cancel</button><button class="btn danger" value="delete">Delete</button></div>
        </form>
    </dialog>
@endif
</body>
</html>
