<?php

namespace App\Http\Controllers;

use App\Models\Campus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isAdministrator() || $user->isCampusAdministrator(), 403);

        $campusQuery = Campus::query();
        $userQuery = User::query();

        if (! $user->isAdministrator()) {
            $campusQuery->whereKey($user->campus_id);
            $userQuery->where('campus_id', $user->campus_id);
        }

        $campuses = (clone $campusQuery)
            ->withCount(['users as student_accounts_count' => fn ($query) => $query->where('role', 'student')])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'activeCampusCount' => (clone $campusQuery)->where('is_active', true)->count(),
            'totalCampusCount' => (clone $campusQuery)->count(),
            'studentCount' => (clone $userQuery)->where('role', 'student')->count(),
            'teacherCount' => (clone $userQuery)->where('role', 'teacher')->count(),
            'familyCount' => (clone $userQuery)->where('role', 'parent')->count(),
            'campuses' => $campuses,
        ]);
    }
}
