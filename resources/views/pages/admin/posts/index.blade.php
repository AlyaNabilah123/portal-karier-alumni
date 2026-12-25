<x-admin.layout title="Kelola Berita & Pengumuman">
  @php
    $editingPost = $editing;
    $formAction = $editingPost ? route('admin.posts.update', $editingPost) : route('admin.posts.store');
  @endphp

  <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
    <div>
      <h1 class="text-headline-md lg:text-headline-lg text-light-primary">Kelola Berita &amp; Pengumuman</h1>
      <p class="text-body-md text-light-on-surface-variant">Tambah, ubah, dan hapus konten berita serta pengumuman portal.</p>
    </div>
    <a href="{{ route('admin.posts.index') }}#formulir-konten" class="inline-flex items-center justify-center gap-gutter-sm self-start px-gutter-md py-2.5 rounded bg-light-secondary text-light-on-secondary hover:opacity-90 transition-opacity duration-150">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
      <span class="text-label-lg">Tambah Konten</span>
    </a>
  </header>

  <section class="w-full overflow-x-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-md">
    <table class="w-full text-left border-collapse min-w-max">
      <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
        <tr>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Judul</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Kategori</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Slug</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Tanggal Terbit</th>
          <th scope="col" class="px-gutter-md py-3 text-right text-label-md text-light-on-surface-variant">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant">
        @forelse ($posts as $post)
          <tr class="hover:bg-light-surface-container-low {{ $editingPost?->is($post) ? 'bg-light-surface-container-low' : '' }}">
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface font-medium">{{ $post->title }}</td>
            <td class="px-gutter-md py-3.5">
              <span class="inline-flex items-center px-gutter-sm py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container text-label-sm">{{ $post->category === 'berita' ? 'Berita' : 'Pengumuman' }}</span>
            </td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant">{{ $post->slug }}</td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant tabular-nums">{{ $post->published_at?->format('d M Y') ?? '-' }}</td>
            <td class="px-gutter-md py-3.5 text-right">
              <div class="inline-flex items-center gap-gutter-sm">
                <a href="{{ route('admin.posts.edit', $post) }}#formulir-konten" class="px-gutter-sm py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary text-label-md hover:bg-light-surface-container-low">Ubah</a>
                <x-admin.delete-form :action="route('admin.posts.destroy', $post)" :label="$post->title" entity="konten" />
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="px-gutter-md py-gutter-lg text-center text-body-md text-light-on-surface-variant">Belum ada konten berita atau pengumuman.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </section>

  <section id="formulir-konten" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
    <h2 class="text-title-lg lg:text-headline-sm text-light-primary">Formulir Tambah / Ubah Konten</h2>

    <form method="POST" action="{{ $formAction }}" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md" novalidate>
      @csrf
      @if ($editingPost)
        @method('PUT')
      @endif

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Kategori</span>
        <select name="category" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('category') border-light-error @else border-light-outline-variant @enderror">
          <option value="berita" @selected(old('category', $editingPost?->category) === 'berita')>Berita</option>
          <option value="pengumuman" @selected(old('category', $editingPost?->category) === 'pengumuman')>Pengumuman</option>
        </select>
        @error('category') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Tanggal Terbit</span>
        <input type="date" name="published_at" value="{{ old('published_at', $editingPost?->published_at?->format('Y-m-d')) }}" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('published_at') border-light-error @else border-light-outline-variant @enderror">
        @error('published_at') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="sm:col-span-2 flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Judul</span>
        <input type="text" name="title" value="{{ old('title', $editingPost?->title) }}" placeholder="Contoh: Job Fair Kampus 2026 Dibuka" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('title') border-light-error @else border-light-outline-variant @enderror">
        @error('title') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="sm:col-span-2 flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Slug</span>
        <input type="text" name="slug" value="{{ old('slug', $editingPost?->slug) }}" placeholder="contoh-job-fair-kampus-2026" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('slug') border-light-error @else border-light-outline-variant @enderror">
        <span class="text-label-sm text-light-on-surface-variant">Gunakan huruf kecil, angka, dan tanda strip.</span>
        @error('slug') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="sm:col-span-2 flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">URL Gambar</span>
        <input type="url" name="image" value="{{ old('image', $editingPost?->image) }}" placeholder="https://contoh.test/gambar.jpg" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('image') border-light-error @else border-light-outline-variant @enderror">
        @error('image') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="sm:col-span-2 flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Isi Konten</span>
        <textarea name="content" rows="6" placeholder="Tuliskan isi berita atau pengumuman..." class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('content') border-light-error @else border-light-outline-variant @enderror">{{ old('content', $editingPost?->content) }}</textarea>
        @error('content') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <div class="sm:col-span-2 flex items-center justify-end gap-gutter-sm pt-gutter-sm">
        <a href="{{ route('admin.posts.index') }}" class="px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface text-label-lg hover:bg-light-surface-container-low">Batal</a>
        <button type="submit" class="px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary text-label-lg hover:bg-light-primary-container">
          {{ $editingPost ? 'Simpan Perubahan' : 'Simpan Konten' }}
        </button>
      </div>
    </form>
  </section>
</x-admin.layout>
