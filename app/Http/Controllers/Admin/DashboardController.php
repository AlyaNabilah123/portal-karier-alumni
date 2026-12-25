<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\JobVacancy;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = now()->toDateString();

        return view('pages.admin.dashboard', [
            'activeJobsCount' => JobVacancy::query()
                ->where('is_published', true)
                ->where(function ($query) use ($today) {
                    $query->whereNull('deadline')->orWhereDate('deadline', '>=', $today);
                })
                ->count(),
            'alumniCount' => Alumni::query()->count(),
            'postsCount' => Post::query()->count(),
        ]);
    }
}
