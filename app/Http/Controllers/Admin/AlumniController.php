<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlumniRequest;
use App\Models\Alumni;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.alumni.index', [
            'alumni' => Alumni::query()->with('studyProgram')->orderBy('name')->get(),
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
            'editing' => null,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.alumni.index');
    }

    public function store(AlumniRequest $request): RedirectResponse
    {
        Alumni::query()->create($request->validated());

        return redirect()->route('admin.alumni.index')->with('status', 'Data alumni berhasil ditambahkan.');
    }

    public function edit(Alumni $alumni): View
    {
        return view('pages.admin.alumni.index', [
            'alumni' => Alumni::query()->with('studyProgram')->orderBy('name')->get(),
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
            'editing' => $alumni,
        ]);
    }

    public function update(AlumniRequest $request, Alumni $alumni): RedirectResponse
    {
        $alumni->update($request->validated());

        return redirect()->route('admin.alumni.index')->with('status', 'Data alumni berhasil diperbarui.');
    }

    public function destroy(Alumni $alumni): RedirectResponse
    {
        $alumni->delete();

        return redirect()->route('admin.alumni.index')->with('status', 'Data alumni berhasil dihapus.');
    }
}
