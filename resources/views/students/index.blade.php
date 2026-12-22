@extends('layouts.app')

@section('title', 'Students')
@section('breadcrumb', 'Students')

@section('content')
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <p class="text-sm font-medium text-indigo-600">Learner records</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">Students</h1>
            <p class="mt-2 text-sm text-slate-500">Keep enrollment and guardian details organized by campus.</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-100 transition hover:bg-indigo-700">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Enroll student
        </a>
    </div>

    <section class="mt-7 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-100/70">
        <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Student directory <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-500">{{ $students->total() }}</span></h2>
                    <p class="mt-1 text-xs text-slate-500">Search by student name, number, or grade/program.</p>
                </div>
                <form method="GET" action="{{ route('students.index') }}" class="grid gap-2 sm:grid-cols-2 lg:flex">
                    <label for="student-search" class="sr-only">Search students</label>
                    <input id="student-search" type="search" name="search" value="{{ request('search') }}" placeholder="Name, student number..." class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 lg:w-56">
                    <label for="status" class="sr-only">Enrollment status</label>
                    <select id="status" name="status" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-600 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        <option value="">All statuses</option>
                        @foreach (['applicant' => 'Applicant', 'active' => 'Active', 'graduated' => 'Graduated', 'withdrawn' => 'Withdrawn'] as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @if (auth()->user()->isAdministrator())
                        <label for="campus_id" class="sr-only">Campus</label>
                        <select id="campus_id" name="campus_id" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-600 outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            <option value="">All campuses</option>
                            @foreach ($campuses as $campus)
                                <option value="{{ $campus->id }}" @selected((string) request('campus_id') === (string) $campus->id)>{{ $campus->name }}</option>
                            @endforeach
                        </select>
                    @endif
                    <button class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">Filter</button>
                </form>
            </div>
        </div>

        @if ($students->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-slate-50/80 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">
                        <tr><th class="px-6 py-3.5">Student</th><th class="px-6 py-3.5">Campus</th><th class="px-6 py-3.5">Program</th><th class="px-6 py-3.5">Admission date</th><th class="px-6 py-3.5">Status</th><th class="px-6 py-3.5"><span class="sr-only">Actions</span></th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($students as $student)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-sky-50 text-sm font-bold text-sky-700">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($student->first_name, 0, 1).\Illuminate\Support\Str::substr($student->last_name, 0, 1)) }}</span>
                                        <span>
                                            <span class="block font-semibold text-slate-800">{{ $student->first_name }} {{ $student->last_name }}</span>
                                            <span class="mt-1 block text-xs text-slate-400">{{ $student->student_number }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $student->campus->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="block text-xs font-semibold text-slate-700">{{ $student->grade_or_program }}</span>
                                    <span class="mt-1 block text-[10px] text-slate-400">{{ $student->education_level === 'k12' ? 'K–12' : 'Higher education' }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500">{{ $student->admission_date->format('M j, Y') }}</td>
                                <td class="px-6 py-4">
                                    @php($statusClasses = ['active' => 'bg-emerald-50 text-emerald-700', 'applicant' => 'bg-amber-50 text-amber-700', 'graduated' => 'bg-indigo-50 text-indigo-700', 'withdrawn' => 'bg-slate-100 text-slate-500'])
                                    <span @class(['inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold capitalize', $statusClasses[$student->status]])>{{ $student->status }}</span>
                                </td>
                                <td class="px-6 py-4 text-right"><a href="{{ route('students.edit', $student) }}" class="rounded-lg px-3 py-2 text-xs font-semibold text-indigo-600 hover:bg-indigo-50">Edit record</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $students->links() }}</div>
        @else
            <div class="px-6 py-14 text-center">
                <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-sky-50 text-sky-600">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.2a3.5 3.5 0 0 1 0 6.6M18 14a5 5 0 0 1 3 4.6V20"/></svg>
                </span>
                <h2 class="mt-4 text-sm font-semibold text-slate-900">{{ request('search') || request('status') || request('campus_id') ? 'No matching students' : 'No student records yet' }}</h2>
                <p class="mx-auto mt-1 max-w-sm text-xs leading-5 text-slate-500">{{ request('search') || request('status') || request('campus_id') ? 'Try adjusting your search or filters.' : 'Enroll your first student to start building your school directory.' }}</p>
                @unless (request('search') || request('status') || request('campus_id'))
                    <a href="{{ route('students.create') }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-700">Enroll a student</a>
                @endunless
            </div>
        @endif
    </section>
@endsection
