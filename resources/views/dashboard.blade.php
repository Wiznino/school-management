@extends('layouts.app')

@section('title', 'Overview')
@section('breadcrumb', 'Overview')

@section('content')
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-medium text-slate-500">{{ now()->format('l, F j, Y') }}</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">Good day, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }} <span aria-hidden="true">✦</span></h1>
            <p class="mt-2 text-sm text-slate-500">Here’s a clear view of your school community.</p>
        </div>
        @can('create', \App\Models\Campus::class)
            <a href="{{ route('campuses.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-100 transition hover:bg-indigo-700">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Add a campus
            </a>
        @endcan
    </div>

    <section aria-label="School summary" class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-100/70">
            <div class="flex items-center justify-between">
                <span class="grid size-10 place-items-center rounded-xl bg-indigo-50 text-indigo-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 20V8l8-4 8 4v12"/><path d="M8 20v-6h8v6M8 9h.01M12 9h.01M16 9h.01"/></svg>
                </span>
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700">Campuses</span>
            </div>
            <p class="mt-5 text-3xl font-semibold tracking-tight text-slate-950">{{ number_format($totalCampusCount) }}</p>
            <p class="mt-1 text-sm text-slate-500">{{ number_format($activeCampusCount) }} currently active</p>
        </article>
        <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-100/70">
            <div class="flex items-center justify-between">
                <span class="grid size-10 place-items-center rounded-xl bg-sky-50 text-sky-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.2a3.5 3.5 0 0 1 0 6.6M18 14a5 5 0 0 1 3 4.6V20"/></svg>
                </span>
                <span class="rounded-full bg-sky-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-sky-700">Learners</span>
            </div>
            <p class="mt-5 text-3xl font-semibold tracking-tight text-slate-950">{{ number_format($studentCount) }}</p>
            <p class="mt-1 text-sm text-slate-500">Active student profiles</p>
        </article>
        <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-100/70">
            <div class="flex items-center justify-between">
                <span class="grid size-10 place-items-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 3.5 7v1.5c0 5.2 3.6 9.9 8.5 12 4.9-2.1 8.5-6.8 8.5-12V7L12 3Z"/><path d="M9 12h6M12 9v6"/></svg>
                </span>
                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-700">Educators</span>
            </div>
            <p class="mt-5 text-3xl font-semibold tracking-tight text-slate-950">{{ number_format($teacherCount) }}</p>
            <p class="mt-1 text-sm text-slate-500">Teacher accounts</p>
        </article>
        <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-100/70">
            <div class="flex items-center justify-between">
                <span class="grid size-10 place-items-center rounded-xl bg-rose-50 text-rose-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M17 7a3 3 0 0 1 0 6M18 15a4 4 0 0 1 3 3.9"/></svg>
                </span>
                <span class="rounded-full bg-rose-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-rose-700">Families</span>
            </div>
            <p class="mt-5 text-3xl font-semibold tracking-tight text-slate-950">{{ number_format($familyCount) }}</p>
            <p class="mt-1 text-sm text-slate-500">Parent and guardian accounts</p>
        </article>
    </section>

    <div class="mt-7 grid gap-5 xl:grid-cols-[1.5fr_0.85fr]">
        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-100/70">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5 sm:px-6">
                <div>
                    <h2 class="font-semibold text-slate-900">Campus directory</h2>
                    <p class="mt-1 text-xs text-slate-500">A quick look at your campuses and learner accounts.</p>
                </div>
                <a href="{{ route('campuses.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">View all <span aria-hidden="true">→</span></a>
            </div>
            @if ($campuses->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-sm">
                        <thead class="bg-slate-50/80 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">
                            <tr><th class="px-6 py-3">Campus</th><th class="px-6 py-3">Education</th><th class="px-6 py-3">Learners</th><th class="px-6 py-3">Status</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($campuses as $campus)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-6 py-4">
                                        <span class="font-semibold text-slate-800">{{ $campus->name }}</span>
                                        <span class="mt-1 block text-xs text-slate-400">{{ $campus->city }}, {{ $campus->country }} · {{ $campus->code }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-slate-500">{{ collect($campus->education_levels)->map(fn ($level) => $level === 'k12' ? 'K–12' : 'Higher ed')->join(', ') }}</td>
                                    <td class="px-6 py-4 font-medium text-slate-700">{{ number_format($campus->active_students_count) }}</td>
                                    <td class="px-6 py-4">
                                        <span @class([
                                            'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-bold',
                                            'bg-emerald-50 text-emerald-700' => $campus->is_active,
                                            'bg-slate-100 text-slate-500' => ! $campus->is_active,
                                        ])><span class="size-1.5 rounded-full bg-current"></span>{{ $campus->is_active ? 'Active' : 'Inactive' }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="px-6 py-12 text-center">
                    <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-indigo-50 text-indigo-600">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 20V8l8-4 8 4v12"/><path d="M8 20v-6h8v6"/></svg>
                    </span>
                    <h3 class="mt-4 text-sm font-semibold text-slate-900">Your campus directory starts here</h3>
                    <p class="mx-auto mt-1 max-w-sm text-xs leading-5 text-slate-500">Add your first campus to begin organizing the school community across locations.</p>
                    @can('create', \App\Models\Campus::class)
                        <a href="{{ route('campuses.create') }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-700">Create a campus</a>
                    @endcan
                </div>
            @endif
        </section>

        <aside class="rounded-2xl bg-slate-900 p-6 text-white shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-indigo-300">Your next step</p>
                    <h2 class="mt-3 text-xl font-semibold tracking-tight">Build a stronger school picture.</h2>
                </div>
                <span class="grid size-10 place-items-center rounded-xl bg-white/10 text-amber-300">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"/><path d="m19 16 .8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16Z"/></svg>
                </span>
            </div>
            <p class="mt-3 text-sm leading-6 text-slate-300">Set up every campus first. Student records, academics, attendance, and finance will connect to this foundation.</p>
            <div class="mt-6 space-y-3">
                <div class="flex items-center gap-3 rounded-xl bg-white/5 px-3 py-3">
                    <span class="grid size-7 place-items-center rounded-full bg-emerald-400/15 text-xs font-bold text-emerald-300">1</span>
                    <span class="text-sm font-medium">Campus foundation</span>
                    <span class="ml-auto text-[10px] font-semibold uppercase tracking-wider text-emerald-300">Ready</span>
                </div>
                <div class="flex items-center gap-3 rounded-xl bg-white/5 px-3 py-3">
                    <span class="grid size-7 place-items-center rounded-full bg-emerald-400/15 text-xs font-bold text-emerald-300">2</span>
                    <span class="text-sm font-medium text-slate-200">Student records</span>
                    <span class="ml-auto text-[10px] font-semibold uppercase tracking-wider text-emerald-300">Ready</span>
                </div>
                <div class="flex items-center gap-3 rounded-xl bg-white/5 px-3 py-3">
                    <span class="grid size-7 place-items-center rounded-full bg-white/10 text-xs font-bold text-slate-300">3</span>
                    <span class="text-sm font-medium text-slate-200">Academic setup</span>
                    <span class="ml-auto text-[10px] font-semibold uppercase tracking-wider text-slate-400">Next</span>
                </div>
            </div>
            <a href="{{ route('campuses.index') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-indigo-300 transition hover:text-white">Manage campuses <span aria-hidden="true">→</span></a>
        </aside>
    </div>
@endsection
