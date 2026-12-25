<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.posts.index', [
            'posts' => Post::query()->latest('published_at')->latest()->get(),
            'editing' => null,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.posts.index');
    }

    public function store(PostRequest $request): RedirectResponse
    {
        Post::query()->create($request->validated());

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('pages.admin.posts.index', [
            'posts' => Post::query()->latest('published_at')->latest()->get(),
            'editing' => $post,
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $post->update($request->validated());

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Konten berhasil dihapus.');
    }
}
