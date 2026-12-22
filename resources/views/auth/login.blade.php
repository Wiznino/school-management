<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in · Northstar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 font-sans text-slate-900 antialiased">
    <main class="grid min-h-screen lg:grid-cols-[1fr_0.85fr]">
        <section class="relative hidden overflow-hidden bg-indigo-700 p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="absolute -right-36 -top-32 size-[34rem] rounded-full border border-white/10"></div>
            <div class="absolute -right-12 -top-8 size-[26rem] rounded-full border border-white/10"></div>
            <div class="absolute -bottom-52 -left-20 size-[34rem] rounded-full bg-indigo-600"></div>
            <a href="{{ route('login') }}" class="relative flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-2xl bg-white text-lg font-bold text-indigo-700">N</span>
                <span class="text-lg font-bold tracking-tight">Northstar</span>
            </a>
            <div class="relative max-w-xl">
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-indigo-200">One school. Every possibility.</p>
                <h1 class="mt-5 text-5xl font-semibold leading-[1.12] tracking-tight">A clearer view of your school day.</h1>
                <p class="mt-6 max-w-md text-base leading-7 text-indigo-100">Bring your campuses, teams, and learning community together in one thoughtfully designed workspace.</p>
                <div class="mt-10 flex items-center gap-3 text-sm text-indigo-100">
                    <span class="flex -space-x-2">
                        <span class="grid size-8 place-items-center rounded-full border-2 border-indigo-700 bg-amber-200 text-xs font-bold text-amber-900">A</span>
                        <span class="grid size-8 place-items-center rounded-full border-2 border-indigo-700 bg-emerald-200 text-xs font-bold text-emerald-900">T</span>
                        <span class="grid size-8 place-items-center rounded-full border-2 border-indigo-700 bg-rose-200 text-xs font-bold text-rose-900">S</span>
                    </span>
                    Designed for administrators, teachers, students, and families
                </div>
            </div>
            <p class="relative text-xs text-indigo-200">A calmer way to run school operations.</p>
        </section>

        <section class="flex items-center justify-center bg-slate-50 px-6 py-12">
            <div class="w-full max-w-md">
                <a href="{{ route('login') }}" class="mb-12 flex items-center gap-3 lg:hidden">
                    <span class="grid size-10 place-items-center rounded-xl bg-indigo-600 font-bold text-white">N</span>
                    <span class="text-lg font-bold tracking-tight text-slate-950">Northstar</span>
                </a>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-indigo-600">Welcome back</p>
                <h2 class="mt-3 text-3xl font-semibold tracking-tight text-slate-950">Sign in to your workspace</h2>
                <p class="mt-2 text-sm text-slate-500">Use your school administrator account to continue.</p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" placeholder="you@school.edu">
                        @error('email')
                            <p class="mt-2 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password" class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" placeholder="Enter your password">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-500">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Keep me signed in
                    </label>
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200">
                        Sign in
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </button>
                </form>

                <p class="mt-8 text-center text-xs leading-5 text-slate-400">Need an administrator account? Create the first one with<br><code class="rounded bg-slate-100 px-1.5 py-0.5 text-slate-600">php artisan school:admin-create</code></p>
            </div>
        </section>
    </main>
</body>
</html>
