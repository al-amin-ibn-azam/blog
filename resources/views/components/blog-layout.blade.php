<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex max-w-3xl flex-wrap items-center justify-between gap-3 px-4 py-4">
            <a href="{{ route('posts.index') }}" class="text-xl font-bold tracking-tight text-indigo-600">{{ config('app.name') }}</a>
            @auth
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('profile.edit') }}" class="text-slate-600 hover:text-slate-900">{{ Auth::user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-slate-500 hover:text-slate-900">Log out</button>
                    </form>
                    <a href="{{ route('posts.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 font-medium text-white hover:bg-indigo-700">New post</a>
                </div>
            @endauth
        </nav>
    </header>
    <main class="mx-auto max-w-3xl px-4 py-10">
        @if (session('status'))
            <p role="status" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</p>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
