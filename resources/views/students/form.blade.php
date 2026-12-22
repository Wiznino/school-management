@extends('layouts.app')

@php($isEditing = $student !== null)

@section('title', $isEditing ? 'Edit student' : 'Enroll student')
@section('breadcrumb', $isEditing ? 'Edit student' : 'New student')

@section('content')
    <div class="mx-auto max-w-5xl">
        <a href="{{ route('students.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-indigo-600"><span aria-hidden="true">←</span> Back to students</a>
        <div class="mt-5">
            <p class="text-sm font-medium text-indigo-600">Student records</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">{{ $isEditing ? 'Update student record' : 'Enroll a student' }}</h1>
            <p class="mt-2 text-sm text-slate-500">Enter enrollment, learning, and guardian details. Required fields are marked.</p>
        </div>

        <form method="POST" action="{{ $isEditing ? route('students.update', $student) : route('students.store') }}" class="mt-7 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-100/70">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif
            <div class="space-y-8 p-5 sm:p-8">
                <section>
                    <h2 class="text-sm font-semibold text-slate-900">Enrollment</h2>
                    <p class="mt-1 text-xs text-slate-500">Choose the campus and the learner’s school or higher-education pathway.</p>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="campus_id" class="mb-2 block text-xs font-semibold text-slate-700">Campus <span class="text-rose-500">*</span></label>
                            @if (auth()->user()->isAdministrator())
                                <select id="campus_id" name="campus_id" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                    <option value="">Select a campus</option>
                                    @foreach ($campuses as $campus)
                                        <option value="{{ $campus->id }}" @selected((string) old('campus_id', $student?->campus_id) === (string) $campus->id)>{{ $campus->name }} ({{ $campus->code }})</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="hidden" name="campus_id" value="{{ auth()->user()->campus_id }}">
                                <div class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-3 text-sm text-slate-600">{{ $campuses->first()?->name }}</div>
                            @endif
                            @error('campus_id')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="student_number" class="mb-2 block text-xs font-semibold text-slate-700">Student number <span class="text-rose-500">*</span></label>
                            <input id="student_number" name="student_number" value="{{ old('student_number', $student?->student_number) }}" required maxlength="40" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" placeholder="e.g. STU-2026-001">
                            @error('student_number')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="education_level" class="mb-2 block text-xs font-semibold text-slate-700">Education level <span class="text-rose-500">*</span></label>
                            <select id="education_level" name="education_level" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                <option value="">Select a pathway</option>
                                <option value="k12" @selected(old('education_level', $student?->education_level) === 'k12')>K–12</option>
                                <option value="higher_ed" @selected(old('education_level', $student?->education_level) === 'higher_ed')>Higher education</option>
                            </select>
                            @error('education_level')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="grade_or_program" class="mb-2 block text-xs font-semibold text-slate-700">Grade or program <span class="text-rose-500">*</span></label>
                            <input id="grade_or_program" name="grade_or_program" value="{{ old('grade_or_program', $student?->grade_or_program) }}" required maxlength="120" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" placeholder="e.g. Grade 8 or Bachelor of Science">
                            @error('grade_or_program')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="admission_date" class="mb-2 block text-xs font-semibold text-slate-700">Admission date <span class="text-rose-500">*</span></label>
                            <input id="admission_date" type="date" name="admission_date" value="{{ old('admission_date', $student?->admission_date?->format('Y-m-d')) }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('admission_date')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="status" class="mb-2 block text-xs font-semibold text-slate-700">Enrollment status <span class="text-rose-500">*</span></label>
                            <select id="status" name="status" required class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                @foreach (['applicant' => 'Applicant', 'active' => 'Active', 'graduated' => 'Graduated', 'withdrawn' => 'Withdrawn'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', $student?->status ?? 'active') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <section class="border-t border-slate-100 pt-7">
                    <h2 class="text-sm font-semibold text-slate-900">Student profile</h2>
                    <p class="mt-1 text-xs text-slate-500">Basic details used throughout the school directory.</p>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="first_name" class="mb-2 block text-xs font-semibold text-slate-700">First name <span class="text-rose-500">*</span></label>
                            <input id="first_name" name="first_name" value="{{ old('first_name', $student?->first_name) }}" required maxlength="100" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('first_name')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="last_name" class="mb-2 block text-xs font-semibold text-slate-700">Last name <span class="text-rose-500">*</span></label>
                            <input id="last_name" name="last_name" value="{{ old('last_name', $student?->last_name) }}" required maxlength="100" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('last_name')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="preferred_name" class="mb-2 block text-xs font-semibold text-slate-700">Preferred name</label>
                            <input id="preferred_name" name="preferred_name" value="{{ old('preferred_name', $student?->preferred_name) }}" maxlength="100" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('preferred_name')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="gender" class="mb-2 block text-xs font-semibold text-slate-700">Gender</label>
                            <select id="gender" name="gender" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                <option value="">Prefer not to say</option>
                                @foreach (['female' => 'Female', 'male' => 'Male', 'non_binary' => 'Non-binary', 'prefer_not_to_say' => 'Prefer not to say'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('gender', $student?->gender) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('gender')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="date_of_birth" class="mb-2 block text-xs font-semibold text-slate-700">Date of birth</label>
                            <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $student?->date_of_birth?->format('Y-m-d')) }}" max="{{ now()->toDateString() }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('date_of_birth')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="mb-2 block text-xs font-semibold text-slate-700">Student email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $student?->email) }}" maxlength="255" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('email')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="phone" class="mb-2 block text-xs font-semibold text-slate-700">Student phone</label>
                            <input id="phone" name="phone" value="{{ old('phone', $student?->phone) }}" maxlength="40" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('phone')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <section class="border-t border-slate-100 pt-7">
                    <h2 class="text-sm font-semibold text-slate-900">Parent or guardian</h2>
                    <p class="mt-1 text-xs text-slate-500">Optional contact details for family communication.</p>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="guardian_name" class="mb-2 block text-xs font-semibold text-slate-700">Guardian name</label>
                            <input id="guardian_name" name="guardian_name" value="{{ old('guardian_name', $student?->guardian_name) }}" maxlength="200" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('guardian_name')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="guardian_email" class="mb-2 block text-xs font-semibold text-slate-700">Guardian email</label>
                            <input id="guardian_email" type="email" name="guardian_email" value="{{ old('guardian_email', $student?->guardian_email) }}" maxlength="255" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('guardian_email')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="guardian_phone" class="mb-2 block text-xs font-semibold text-slate-700">Guardian phone</label>
                            <input id="guardian_phone" name="guardian_phone" value="{{ old('guardian_phone', $student?->guardian_phone) }}" maxlength="40" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('guardian_phone')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4 sm:flex-row sm:px-8">
                <a href="{{ route('students.index') }}" class="rounded-xl px-4 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-white">Cancel</a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-indigo-100 transition hover:bg-indigo-700">{{ $isEditing ? 'Save changes' : 'Enroll student' }}</button>
            </div>
        </form>
    </div>
@endsection
