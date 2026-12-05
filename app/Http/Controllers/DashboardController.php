<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $groups = $user->groups()->orderBy('name')->get();
        $activeGroup = $groups->firstWhere('name', 'house1') ?? $groups->first();

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'breadcrumbs' => [
                'Dashboard',
            ],
            'user' => $user,
            'activeGroup' => $activeGroup,
            'roleInGroup' => $activeGroup?->pivot?->role,
        ]);
    }
}
