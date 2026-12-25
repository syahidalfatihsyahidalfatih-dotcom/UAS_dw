<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\MaritimeCourse;
use App\Models\Post;
use App\Models\TrainingShipSchedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = now()->toDateString();

        $stats = [
            'posts' => Post::query()->count(),
            'announcements' => Announcement::query()->count(),
            'courses' => MaritimeCourse::query()->count(),
            'upcoming_schedules' => TrainingShipSchedule::query()
                ->where('start_date', '>=', $today)
                ->whereIn('status', ['dijadwalkan', 'berlangsung'])
                ->count(),
            'users' => User::query()->count(),
        ];

        $latestPosts = Post::query()->with('user')->latest('updated_at')->take(5)->get();

        $upcomingSchedules = TrainingShipSchedule::query()
            ->with('maritimeCourse')
            ->where('start_date', '>=', $today)
            ->whereIn('status', ['dijadwalkan', 'berlangsung'])
            ->orderBy('start_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'title' => 'Dasbor Admin — Universitas Maritim Nusantara',
            'stats' => $stats,
            'latestPosts' => $latestPosts,
            'upcomingSchedules' => $upcomingSchedules,
        ]);
    }
}
