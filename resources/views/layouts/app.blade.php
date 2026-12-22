<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Northstar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <div class="min-h-screen">
        <div data-nav-backdrop class="fixed inset-0 z-30 hidden bg-slate-950/40 md:hidden"></div>
        <aside data-nav-panel class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 md:translate-x-0">
            <a href="{{ route('dashboard') }}" class="flex h-20 items-center gap-3 border-b border-slate-100 px-6">
                <span class="grid size-10 place-items-center rounded-2xl bg-indigo-600 text-lg font-bold text-white shadow-lg shadow-indigo-200">N</span>
                <span>
                    <span class="block text-lg font-bold tracking-tight text-slate-950">Northstar</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-400">School management</span>
                </span>
            </a>

            <div class="px-4 pt-7">
                <p class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Workspace</p>
                <nav class="mt-3 space-y-1">
                    <a href="{{ route('dashboard') }}" @class([
                        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('dashboard'),
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-950' => ! request()->routeIs('dashboard'),
                    ])>
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                        Overview
                    </a>
                    <a href="{{ route('campuses.index') }}" @class([
                        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('campuses.*'),
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-950' => ! request()->routeIs('campuses.*'),
                    ])>
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 20V8l8-4 8 4v12"/><path d="M8 20v-6h8v6M8 9h.01M12 9h.01M16 9h.01"/></svg>
                        Campuses
                    </a>
                    <a href="{{ route('students.index') }}" @class([
                        'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('students.*'),
                        'text-slate-600 hover:bg-slate-50 hover:text-slate-950' => ! request()->routeIs('students.*'),
                    ])>
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.2a3.5 3.5 0 0 1 0 6.6M18 14a5 5 0 0 1 3 4.6V20"/></svg>
                        Students
                    </a>
                </nav>
            </div>

            <div class="mt-8 px-4">
                <p class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Coming next</p>
                <div class="mt-3 space-y-1">
                    @foreach (['Staff & families', 'Academics', 'Attendance', 'Assessments', 'Finance', 'Library & transport', 'Communications', 'Reports'] as $module)
                        <div class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm text-slate-400">
                            <span class="flex items-center gap-3">
                                <span class="size-5 rounded-md border border-slate-200"></span>
                                {{ $module }}
                            </span>
                            <span class="text-[9px] font-semibold uppercase tracking-wider">Soon</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-auto p-4">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs font-semibold text-slate-800">Built for every campus</p>
                    <p class="mt-1 text-xs leading-5 text-slate-500">A shared workspace for K–12 and higher education.</p>
                </div>
            </div>
        </aside>

        <div class="min-h-screen md:pl-72">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur sm:px-7">
                <div class="flex items-center gap-3">
                    <button type="button" data-nav-toggle aria-label="Open navigation" aria-expanded="false" class="grid size-10 place-items-center rounded-xl border border-slate-200 text-slate-600 md:hidden">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="hidden text-xs text-slate-400 sm:block">School operations <span class="px-1">/</span> <span class="font-semibold text-slate-700">@yield('breadcrumb', 'Overview')</span></div>
                    <div class="text-xs font-semibold text-slate-700 sm:hidden">@yield('breadcrumb', 'Overview')</div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden text-right sm:block">
                        <span class="block text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</span>
                        <span class="block text-[11px] capitalize text-slate-400">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
                    </span>
                    <span class="grid size-9 place-items-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg px-2 py-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">Sign out</button>
                    </form>
                </div>
            </header>

            <main class="mx-auto max-w-[1440px] px-4 py-7 sm:px-7 lg:px-9">
                @if (session('status'))
                    <div role="status" class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        <span class="grid size-6 place-items-center rounded-full bg-emerald-100">✓</span>
                        {{ session('status') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
