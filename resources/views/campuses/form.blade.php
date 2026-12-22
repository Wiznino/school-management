@extends('layouts.app')

@php($isEditing = $campus !== null)

@section('title', $isEditing ? 'Edit campus' : 'Add campus')
@section('breadcrumb', $isEditing ? 'Edit campus' : 'New campus')

@section('content')
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('campuses.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-indigo-600"><span aria-hidden="true">←</span> Back to campuses</a>
        <div class="mt-5">
            <p class="text-sm font-medium text-indigo-600">Campus setup</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">{{ $isEditing ? 'Update campus details' : 'Add a campus' }}</h1>
            <p class="mt-2 text-sm text-slate-500">Keep location and education details accurate for school-wide records.</p>
        </div>

        <form method="POST" action="{{ $isEditing ? route('campuses.update', $campus) : route('campuses.store') }}" class="mt-7 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-100/70">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif
            <div class="space-y-8 p-5 sm:p-8">
                <section>
                    <h2 class="text-sm font-semibold text-slate-900">Campus identity</h2>
                    <p class="mt-1 text-xs text-slate-500">A name and unique code help staff identify the right location.</p>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="name" class="mb-2 block text-xs font-semibold text-slate-700">Campus name <span class="text-rose-500">*</span></label>
                            <input id="name" name="name" value="{{ old('name', $campus?->name) }}" required maxlength="120" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" placeholder="e.g. Riverside Campus">
                            @error('name')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="code" class="mb-2 block text-xs font-semibold text-slate-700">Campus code <span class="text-rose-500">*</span></label>
                            <input id="code" name="code" value="{{ old('code', $campus?->code) }}" required maxlength="30" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" placeholder="e.g. RIV-01">
                            @error('code')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="timezone" class="mb-2 block text-xs font-semibold text-slate-700">Time zone <span class="text-rose-500">*</span></label>
                            <input id="timezone" name="timezone" value="{{ old('timezone', $campus?->timezone ?? 'UTC') }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" placeholder="UTC">
                            @error('timezone')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <section class="border-t border-slate-100 pt-7">
                    <h2 class="text-sm font-semibold text-slate-900">Location and contact</h2>
                    <p class="mt-1 text-xs text-slate-500">These details help your school community find the right campus.</p>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="address" class="mb-2 block text-xs font-semibold text-slate-700">Street address</label>
                            <input id="address" name="address" value="{{ old('address', $campus?->address) }}" maxlength="255" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" placeholder="Street and number">
                            @error('address')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="city" class="mb-2 block text-xs font-semibold text-slate-700">City <span class="text-rose-500">*</span></label>
                            <input id="city" name="city" value="{{ old('city', $campus?->city) }}" required maxlength="100" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('city')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="country" class="mb-2 block text-xs font-semibold text-slate-700">Country <span class="text-rose-500">*</span></label>
                            <input id="country" name="country" value="{{ old('country', $campus?->country) }}" required maxlength="100" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            @error('country')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="mb-2 block text-xs font-semibold text-slate-700">Campus email</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $campus?->email) }}" maxlength="255" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" placeholder="office@school.edu">
                            @error('email')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="phone" class="mb-2 block text-xs font-semibold text-slate-700">Phone</label>
                            <input id="phone" name="phone" value="{{ old('phone', $campus?->phone) }}" maxlength="40" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100" placeholder="+1 555 0100">
                            @error('phone')<p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <section class="border-t border-slate-100 pt-7">
                    <h2 class="text-sm font-semibold text-slate-900">Education levels</h2>
                    <p class="mt-1 text-xs text-slate-500">Choose every learning pathway offered at this campus.</p>
                    @php($selectedLevels = old('education_levels', $campus?->education_levels ?? ['k12', 'higher_ed']))
                    @php($selectedLevels = is_array($selectedLevels) ? $selectedLevels : [])
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-indigo-300 has-[:checked]:border-indigo-400 has-[:checked]:bg-indigo-50/60">
                            <input type="checkbox" name="education_levels[]" value="k12" @checked(in_array('k12', $selectedLevels, true)) class="mt-0.5 size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span><span class="block text-sm font-semibold text-slate-800">K–12</span><span class="mt-1 block text-xs leading-5 text-slate-500">Primary and secondary education</span></span>
                        </label>
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 p-4 transition hover:border-indigo-300 has-[:checked]:border-indigo-400 has-[:checked]:bg-indigo-50/60">
                            <input type="checkbox" name="education_levels[]" value="higher_ed" @checked(in_array('higher_ed', $selectedLevels, true)) class="mt-0.5 size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span><span class="block text-sm font-semibold text-slate-800">Higher education</span><span class="mt-1 block text-xs leading-5 text-slate-500">College and university programs</span></span>
                        </label>
                    </div>
                    @error('education_levels')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                    @error('education_levels.*')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                </section>

                @if ($isEditing && auth()->user()->isAdministrator())
                    <section class="border-t border-slate-100 pt-7">
                        <h2 class="text-sm font-semibold text-slate-900">Campus status</h2>
                        <label class="mt-3 flex items-center gap-3">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $campus->is_active)) class="size-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-sm text-slate-600">This campus is active</span>
                        </label>
                    </section>
                @endif
            </div>

            <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4 sm:flex-row sm:px-8">
                <a href="{{ route('campuses.index') }}" class="rounded-xl px-4 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-white">Cancel</a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-indigo-100 transition hover:bg-indigo-700">{{ $isEditing ? 'Save changes' : 'Create campus' }}</button>
            </div>
        </form>
    </div>
@endsection
