<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $totalEmployees = User::query()->where('role', 'employee')->count();

        $hadirHariIni = Attendance::query()
            ->whereDate('tanggal', $today)
            ->whereNotNull('jam_masuk')
            ->count();

        $pendingLeaves = LeaveRequest::query()
            ->whereIn('status', ['pending', 'cancellation_requested'])
            ->count();

        return view('admin.dashboard', [
            'totalEmployees' => $totalEmployees,
            'hadirHariIni' => $hadirHariIni,
            'pendingLeaves' => $pendingLeaves,
        ]);
    }

    public function stats()
    {
        $today = now()->toDateString();

        $totalEmployees = User::query()->where('role', 'employee')->count();

        $hadirHariIni = Attendance::query()
            ->whereDate('tanggal', $today)
            ->whereNotNull('jam_masuk')
            ->count();

        $pendingLeaves = LeaveRequest::query()
            ->whereIn('status', ['pending', 'cancellation_requested'])
            ->count();

        return response()->json([
            'totalEmployees' => $totalEmployees,
            'hadirHariIni' => $hadirHariIni,
            'pendingLeaves' => $pendingLeaves,
        ]);
    }
}
