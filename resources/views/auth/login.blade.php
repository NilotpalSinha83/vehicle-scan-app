<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in — {{ config('app.name', 'Vehicle Scan') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-6 py-12">
        <div class="pointer-events-none absolute -top-32 left-1/2 h-96 w-[42rem] -translate-x-1/2 rounded-full bg-gradient-to-br from-indigo-200/60 via-violet-100/50 to-transparent blur-3xl"></div>

        <div class="relative w-full max-w-sm">
            <div class="mb-8 flex flex-col items-center text-center">
                <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/30">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" class="h-6 w-6">
                        <path d="M3 13l1.5-4.5A2 2 0 0 1 6.4 7h11.2a2 2 0 0 1 1.9 1.5L21 13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="3" y="13" width="18" height="6" rx="1.5" stroke="currentColor" stroke-width="1.8"/>
                        <circle cx="7.5" cy="19" r="1.2" fill="currentColor"/>
                        <circle cx="16.5" cy="19" r="1.2" fill="currentColor"/>
                    </svg>
                </span>
                <h1 class="text-xl font-semibold tracking-tight">Welcome back</h1>
                <p class="mt-1 text-sm text-slate-500">Sign in to scan and track vehicle plates</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-900/5">
                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        <ul class="list-inside list-disc space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                        <input id="password" type="password" name="password" required
                               class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                    </div>

                    <label class="flex select-none items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember"
                               class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500/40">
                        Remember me
                    </label>

                    <button type="submit"
                            class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700">
                        Log in
                    </button>
                </form>

                @if (config('app.demo_login_enabled', true))
                    <div class="my-6 flex items-center gap-3 text-xs font-medium uppercase tracking-wide text-slate-400">
                        <span class="h-px flex-1 bg-slate-200"></span>
                        or
                        <span class="h-px flex-1 bg-slate-200"></span>
                    </div>

                    <form method="POST" action="{{ route('login.demo') }}">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                            Try the demo
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
