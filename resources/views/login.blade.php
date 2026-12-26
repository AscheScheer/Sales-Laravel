<x-layout title="Sign in" guest>
    <main class="login">
        <section class="login-side">
            <x-logo />
            <div class="login-inner">
                <h1>Welcome back</h1>
                <p>Sign in to your sales workspace.</p>

                <form method="post" action="{{ route('login.store') }}" class="stack">
                    @csrf
                    <label>Email address
                        <span class="input-icon"><i data-lucide="mail"></i>
                            <input type="email" name="email" placeholder="you@company.com" autocomplete="username" value="{{ old('email') }}" required>
                        </span>
                    </label>
                    <div>
                        <label for="password">Password</label>
                        <div class="input-icon">
                            <i data-lucide="lock-keyhole"></i>
                            <input id="password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                            <button type="button" id="show-password" aria-label="Show password" class="icon-button"><i data-lucide="eye"></i></button>
                        </div>
                    </div>
                    @if ($errors->any())
                        <p role="alert" class="error">{{ $errors->first() }}</p>
                    @endif
                    <label class="check"><input type="checkbox" name="remember" value="1"> Remember me</label>
                    <button class="btn primary">Sign in <i data-lucide="arrow-right"></i></button>
                </form>
                @if (app()->isLocal() && config('app.demo'))
                    <button class="btn demo" id="demo" type="button" data-email="demo@strata.test" data-password="StrataDemo!26">
                        <i data-lucide="mouse-pointer-click"></i> Fill demo credentials
                    </button>
                @endif
            </div>
            <small>&copy; {{ now()->year }} Strata</small>
        </section>
        <aside class="login-art">
            <x-illustration />
            <div>
                <h2>Your sales,<br>in focus.</h2>
                <p>Track every sale, compare brands,<br>and chart your growth.</p>
            </div>
        </aside>
    </main>
</x-layout>
