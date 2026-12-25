<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JobVacancyRequest;
use App\Models\JobVacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JobVacancyController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.jobs.index', [
            'jobs' => JobVacancy::query()->latest()->get(),
            'editing' => null,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.jobs.index');
    }

    public function store(JobVacancyRequest $request): RedirectResponse
    {
        JobVacancy::query()->create($request->validated());

        return redirect()->route('admin.jobs.index')->with('status', 'Lowongan berhasil ditambahkan.');
    }

    public function edit(JobVacancy $jobVacancy): View
    {
        return view('pages.admin.jobs.index', [
            'jobs' => JobVacancy::query()->latest()->get(),
            'editing' => $jobVacancy,
        ]);
    }

    public function update(JobVacancyRequest $request, JobVacancy $jobVacancy): RedirectResponse
    {
        $jobVacancy->update($request->validated());

        return redirect()->route('admin.jobs.index')->with('status', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(JobVacancy $jobVacancy): RedirectResponse
    {
        $jobVacancy->delete();

        return redirect()->route('admin.jobs.index')->with('status', 'Lowongan berhasil dihapus.');
    }
}
