<?php

namespace App\Http\Controllers;

use App\Models\Campus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CampusController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Campus::class);

        $campusQuery = Campus::query()->withCount('users');

        if (! $request->user()->isAdministrator()) {
            $campusQuery->whereKey($request->user()->campus_id);
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();

            $campusQuery->where(function (Builder $query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        return view('campuses.index', [
            'campuses' => $campusQuery->orderBy('name')->paginate(10)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Campus::class);

        return view('campuses.form', ['campus' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Campus::class);

        $data = $request->validate($this->rules());
        $data['is_active'] = true;

        $campus = Campus::create($data);

        return redirect()->route('campuses.index')->with('status', "{$campus->name} was added.");
    }

    public function edit(Campus $campus): View
    {
        Gate::authorize('update', $campus);

        return view('campuses.form', compact('campus'));
    }

    public function update(Request $request, Campus $campus): RedirectResponse
    {
        Gate::authorize('update', $campus);

        $rules = $this->rules($campus);

        if ($request->user()->isAdministrator()) {
            $rules['is_active'] = ['required', 'boolean'];
        }

        $campus->update($request->validate($rules));

        return redirect()->route('campuses.index')->with('status', "{$campus->name} was updated.");
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(?Campus $campus = null): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'code' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('campuses', 'code')->ignore($campus?->getKey()),
            ],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'timezone' => ['required', 'timezone'],
            'education_levels' => ['required', 'array', 'min:1'],
            'education_levels.*' => ['required', 'distinct', Rule::in(['k12', 'higher_ed'])],
        ];
    }
}
