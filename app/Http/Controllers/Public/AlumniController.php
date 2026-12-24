<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $studyProgramId = $request->query('program_studi', '');
        $graduationYear = $request->query('tahun_lulus', '');

        $alumni = Alumni::query()
            ->with('studyProgram')
            ->where('is_visible', true)
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($studyProgramId !== '' && $studyProgramId !== null, function ($query) use ($studyProgramId) {
                $query->where('study_program_id', $studyProgramId);
            })
            ->when($graduationYear !== '' && $graduationYear !== null, function ($query) use ($graduationYear) {
                $query->where('graduation_year', $graduationYear);
            })
            ->orderBy('name')
            ->get();

        $studyPrograms = StudyProgram::query()->orderBy('name')->get();

        $graduationYears = Alumni::query()
            ->where('is_visible', true)
            ->select('graduation_year')
            ->distinct()
            ->orderByDesc('graduation_year')
            ->pluck('graduation_year');

        return view('pages.alumni.index', [
            'alumni' => $alumni,
            'studyPrograms' => $studyPrograms,
            'graduationYears' => $graduationYears,
            'search' => $search,
            'selectedProgram' => (string) $studyProgramId,
            'selectedYear' => (string) $graduationYear,
        ]);
    }
}

