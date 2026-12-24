<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\JobVacancy;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobVacancyController extends Controller
{
    public function index(Request $request): View
    {
        $today = now()->toDateString();
        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('jenis', ''));

        $jobs = JobVacancy::query()
            ->where('is_published', true)
            ->where(function ($query) use ($today) {
                $query->whereNull('deadline')
                    ->orWhereDate('deadline', '>=', $today);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%");
                });
            })
            ->when($type !== '' && $type !== 'Semua Jenis Pekerjaan', function ($query) use ($type) {
                $query->where('type', $type);
            })
            ->orderByRaw('deadline is null')
            ->orderBy('deadline')
            ->latest()
            ->get();

        $types = JobVacancy::query()
            ->where('is_published', true)
            ->where(function ($query) use ($today) {
                $query->whereNull('deadline')
                    ->orWhereDate('deadline', '>=', $today);
            })
            ->whereNotNull('type')
            ->where('type', '!=', '')
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        return view('pages.jobs.index', [
            'jobs' => $jobs,
            'types' => $types,
            'search' => $search,
            'selectedType' => $type,
        ]);
    }

    public function show(string $jobVacancy): View
    {
        $today = now()->toDateString();

        $job = JobVacancy::query()
            ->where('is_published', true)
            ->where(function ($query) use ($today) {
                $query->whereNull('deadline')
                    ->orWhereDate('deadline', '>=', $today);
            })
            ->findOrFail($jobVacancy);

        return view('pages.jobs.show', [
            'job' => $job,
        ]);
    }
}

