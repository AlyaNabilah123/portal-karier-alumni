<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function edit(): View
    {
        $pages = Page::query()
            ->whereIn('key', ['sambutan', 'visi', 'misi'])
            ->pluck('content', 'key');

        return view('pages.admin.pages.edit', [
            'sambutan' => (string) ($pages['sambutan'] ?? ''),
            'visi' => (string) ($pages['visi'] ?? ''),
            'misi' => (string) ($pages['misi'] ?? ''),
        ]);
    }

    public function update(PageRequest $request): RedirectResponse
    {
        $data = $request->validated();

        foreach (['sambutan', 'visi', 'misi'] as $key) {
            Page::query()->updateOrCreate(
                ['key' => $key],
                ['content' => $data[$key]],
            );
        }

        return redirect()->route('admin.pages.edit')->with('status', 'Konten halaman berhasil diperbarui.');
    }
}
