<?php

namespace App\Http\Controllers;

use App\Models\StaffData;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user->isAdmin()) {
            return redirect()->route('staff-data.create')
                ->with('error', 'Akun staff hanya dapat menginput data.');
        }

        return view('dashboard.index', [
            'totalUsers' => User::count(),
            'totalStaff' => User::where('role', User::ROLE_STAFF)->count(),
            'totalInputData' => StaffData::count(),
            'latestStaffData' => StaffData::with('user')->latest()->take(10)->get(),
        ]);
    }
}
