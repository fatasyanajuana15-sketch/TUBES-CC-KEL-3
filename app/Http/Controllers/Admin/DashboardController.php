<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Application;
use App\Models\Community;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $statistics = [
            'activities' => Activity::query()->count(),
            'pending' => Activity::query()->where('status_aktivitas', 'menunggu_verifikasi')->count(),
            'users' => User::query()->where('role', 'user')->count(),
            'communities' => Community::query()->count(),
            'pending_applications' => Application::query()->where('status', 'menunggu')->count(),
            'donations' => Donation::query()->where('status', 'diterima')->sum('amount'),
        ];
        $activities = Activity::query()
            ->with(['community', 'category'])
            ->where('status_aktivitas', 'menunggu_verifikasi')
            ->oldest()
            ->paginate(8);
        $user = $request->user();

        return view('admin.dashboard', compact('activities', 'statistics', 'user'));
    }
}
