<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.study-programs.index', [
            'studyPrograms' => StudyProgram::query()->withCount('alumni')->orderBy('name')->get(),
            'editing' => null,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.study-programs.index');
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        StudyProgram::query()->create($request->validated());

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('pages.admin.study-programs.index', [
            'studyPrograms' => StudyProgram::query()->withCount('alumni')->orderBy('name')->get(),
            'editing' => $studyProgram,
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->update($request->validated());

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->loadCount('alumni');

        if ($studyProgram->alumni_count > 0) {
            return redirect()
                ->route('admin.study-programs.index')
                ->with('error', 'Program studi tidak dapat dihapus karena masih memiliki '.$studyProgram->alumni_count.' data alumni. Pindahkan atau hapus data alumni terkait terlebih dahulu.');
        }

        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
