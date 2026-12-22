<?php

namespace App\Http\Controllers;

use App\Models\Campus;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentController extends Controller
{
    private const STATUSES = ['applicant', 'active', 'graduated', 'withdrawn'];

    private const EDUCATION_LEVELS = ['k12', 'higher_ed'];

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Student::class);

        $filterRules = [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(self::STATUSES)],
        ];

        if ($request->user()->isAdministrator()) {
            $filterRules['campus_id'] = ['nullable', 'integer', Rule::exists('campuses', 'id')];
        }

        $filters = $request->validate($filterRules);

        $studentQuery = Student::query()->with('campus:id,name,code');

        if (! $request->user()->isAdministrator()) {
            $studentQuery->where('campus_id', $request->user()->campus_id);
        } elseif (! empty($filters['campus_id'])) {
            $studentQuery->where('campus_id', $filters['campus_id']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];

            $studentQuery->where(function (Builder $query) use ($search): void {
                $query->where('student_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('grade_or_program', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['status'])) {
            $studentQuery->where('status', $filters['status']);
        }

        return view('students.index', [
            'students' => $studentQuery->orderBy('last_name')->orderBy('first_name')->paginate(12)->withQueryString(),
            'campuses' => $this->campusOptions($request),
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Student::class);

        return view('students.form', [
            'student' => null,
            'campuses' => $this->campusOptions($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Student::class);

        $student = Student::create($this->validatedData($request));

        return redirect()->route('students.index')->with('status', "{$student->first_name} {$student->last_name} was enrolled.");
    }

    public function edit(Request $request, Student $student): View
    {
        Gate::authorize('update', $student);

        return view('students.form', [
            'student' => $student,
            'campuses' => $this->campusOptions($request),
        ]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        Gate::authorize('update', $student);

        $student->update($this->validatedData($request, $student));

        return redirect()->route('students.index')->with('status', "{$student->first_name} {$student->last_name} was updated.");
    }

    private function campusOptions(Request $request): Collection
    {
        return Campus::query()
            ->where('is_active', true)
            ->when(
                ! $request->user()->isAdministrator(),
                fn (Builder $query) => $query->whereKey($request->user()->campus_id),
            )
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'education_levels']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Student $student = null): array
    {
        $campusId = $request->integer('campus_id');
        $campusRule = $request->user()->isAdministrator()
            ? Rule::exists('campuses', 'id')->where('is_active', true)
            : Rule::in([$request->user()->campus_id]);
        $uniqueStudentNumber = Rule::unique('students', 'student_number')
            ->where(fn (QueryBuilder $query) => $query->where('campus_id', $campusId));

        if ($student !== null) {
            $uniqueStudentNumber->ignore($student);
        }

        $data = $request->validate([
            'campus_id' => ['required', 'integer', $campusRule],
            'student_number' => [
                'required',
                'string',
                'max:40',
                'alpha_dash',
                $uniqueStudentNumber,
            ],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'preferred_name' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', Rule::in(['female', 'male', 'non_binary', 'prefer_not_to_say'])],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'education_level' => ['required', Rule::in(self::EDUCATION_LEVELS)],
            'grade_or_program' => ['required', 'string', 'max:120'],
            'admission_date' => ['required', 'date'],
            'status' => ['required', Rule::in(self::STATUSES)],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'guardian_name' => ['nullable', 'string', 'max:200'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'guardian_phone' => ['nullable', 'string', 'max:40'],
        ]);

        $campus = Campus::query()->findOrFail($data['campus_id']);

        if (! in_array($data['education_level'], $campus->education_levels, true)) {
            throw ValidationException::withMessages([
                'education_level' => 'This campus does not offer the selected education level.',
            ]);
        }

        return $data;
    }
}
