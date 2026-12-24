<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\JobVacancy;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $today = now()->toDateString();

        $latestJobs = JobVacancy::query()
            ->where('is_published', true)
            ->where(function ($query) use ($today) {
                $query->whereNull('deadline')
                    ->orWhereDate('deadline', '>=', $today);
            })
            ->orderByRaw('deadline is null')
            ->orderBy('deadline')
            ->latest()
            ->limit(3)
            ->get();

        $news = Post::query()
            ->where('category', 'berita')
            ->whereNotNull('published_at')
            ->whereDate('published_at', '<=', $today)
            ->latest('published_at')
            ->limit(3)
            ->get();

        $announcements = Post::query()
            ->where('category', 'pengumuman')
            ->whereNotNull('published_at')
            ->whereDate('published_at', '<=', $today)
            ->latest('published_at')
            ->limit(3)
            ->get();

        $pages = Page::query()
            ->whereIn('key', ['sambutan', 'visi', 'misi'])
            ->pluck('content', 'key');

        return view('pages.home', [
            'latestJobs' => $latestJobs,
            'news' => $news,
            'announcements' => $announcements,
            'sambutan' => $pages['sambutan'] ?? '',
            'visi' => $pages['visi'] ?? '',
            'misiItems' => collect(preg_split('/\r\n|\r|\n/', (string) ($pages['misi'] ?? '')))
                ->filter(fn ($item) => trim($item) !== '')
                ->values(),
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
            'facilities' => Facility::query()->orderBy('id')->get(),
        ]);
    }
}
