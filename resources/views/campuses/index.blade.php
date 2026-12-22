@extends('layouts.app')

@section('title', 'Campuses')
@section('breadcrumb', 'Campuses')

@section('content')
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-medium text-indigo-600">School structure</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">Campuses</h1>
            <p class="mt-2 text-sm text-slate-500">Manage locations and the learning levels available at each one.</p>
        </div>
        @can('create', \App\Models\Campus::class)
            <a href="{{ route('campuses.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-100 transition hover:bg-indigo-700">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Add campus
            </a>
        @endcan
    </div>

    <section class="mt-7 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-100/70">
        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">All campuses <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-500">{{ $campuses->total() }}</span></h2>
                <p class="mt-1 text-xs text-slate-500">Use search to quickly find a location.</p>
            </div>
            <form method="GET" action="{{ route('campuses.index') }}" class="flex w-full gap-2 sm:w-auto">
                <label for="search" class="sr-only">Search campuses</label>
                <div class="relative flex-1 sm:w-64">
                    <svg class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16 16 4 4"/></svg>
                    <input id="search" type="search" name="search" value="{{ request('search') }}" placeholder="Name, code, or city" class="w-full rounded-xl border border-slate-200 py-2.5 pl-9 pr-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                </div>
                <button class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Search</button>
            </form>
        </div>

        @if ($campuses->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">
                    <thead class="bg-slate-50/80 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">
                        <tr><th class="px-6 py-3.5">Campus</th><th class="px-6 py-3.5">Education levels</th><th class="px-6 py-3.5">Active students</th><th class="px-6 py-3.5">Status</th><th class="px-6 py-3.5"><span class="sr-only">Actions</span></th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($campuses as $campus)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-indigo-50 text-sm font-bold text-indigo-700">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($campus->name, 0, 1)) }}</span>
                                        <span>
                                            <span class="block font-semibold text-slate-800">{{ $campus->name }}</span>
                                            <span class="mt-1 block text-xs text-slate-400">{{ $campus->code }} · {{ $campus->city }}, {{ $campus->country }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($campus->education_levels as $level)
                                            <span class="rounded-md bg-slate-100 px-2 py-1 text-[10px] font-semibold text-slate-600">{{ $level === 'k12' ? 'K–12' : 'Higher education' }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ number_format($campus->active_students_count) }}</td>
                                <td class="px-6 py-4">
                                    <span @class([
                                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-bold',
                                        'bg-emerald-50 text-emerald-700' => $campus->is_active,
                                        'bg-slate-100 text-slate-500' => ! $campus->is_active,
                                    ])><span class="size-1.5 rounded-full bg-current"></span>{{ $campus->is_active ? 'Active' : 'Inactive' }}</span>
                                </td>
                                <td class="px-6 py-4 text-right"><a href="{{ route('campuses.edit', $campus) }}" class="rounded-lg px-3 py-2 text-xs font-semibold text-indigo-600 hover:bg-indigo-50">Manage</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $campuses->links() }}</div>
        @else
            <div class="px-6 py-14 text-center">
                <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 20V8l8-4 8 4v12"/><path d="M8 20v-6h8v6"/></svg>
                </span>
                <h2 class="mt-4 text-sm font-semibold text-slate-900">{{ request('search') ? 'No matching campuses' : 'No campuses yet' }}</h2>
                <p class="mx-auto mt-1 max-w-sm text-xs leading-5 text-slate-500">{{ request('search') ? 'Try another name, campus code, or city.' : 'Create the first campus to start organizing your school.' }}</p>
                @can('create', \App\Models\Campus::class)
                    @unless (request('search'))
                        <a href="{{ route('campuses.create') }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-700">Create campus</a>
                    @endunless
                @endcan
            </div>
        @endif
    </section>
@endsection
