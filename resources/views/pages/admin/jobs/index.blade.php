<x-admin.layout title="Kelola Lowongan">
  @php
    $editingJob = $editing;
    $formAction = $editingJob ? route('admin.jobs.update', $editingJob) : route('admin.jobs.store');
    $isPublished = old('is_published');
    if ($isPublished === null) {
        $isPublished = $editingJob ? ($editingJob->is_published ? '1' : '0') : '1';
    }
  @endphp

  <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
    <div>
      <h1 class="text-headline-md lg:text-headline-lg text-light-primary">Kelola Lowongan</h1>
      <p class="text-body-md text-light-on-surface-variant">Tambah, ubah, dan hapus data lowongan kerja yang tampil pada portal publik.</p>
    </div>
    <a href="{{ route('admin.jobs.index') }}#formulir-lowongan" class="inline-flex items-center justify-center gap-gutter-sm self-start px-gutter-md py-2.5 rounded bg-light-secondary text-light-on-secondary hover:opacity-90 transition-opacity duration-150">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
      <span class="text-label-lg">Tambah Lowongan</span>
    </a>
  </header>

  <section class="w-full overflow-x-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-md">
    <table class="w-full text-left border-collapse min-w-max">
      <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
        <tr>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Posisi</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Perusahaan</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Lokasi</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Jenis</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Batas Lamaran</th>
          <th scope="col" class="px-gutter-md py-3 text-right text-label-md text-light-on-surface-variant">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant">
        @forelse ($jobs as $job)
          <tr class="hover:bg-light-surface-container-low {{ $editingJob?->is($job) ? 'bg-light-surface-container-low' : '' }}">
            <td class="px-gutter-md py-3.5">
              <div class="flex flex-col gap-gutter-xs">
                <span class="text-body-md text-light-on-surface font-medium">{{ $job->title }}</span>
                @unless ($job->is_published)
                  <span class="self-start inline-flex items-center px-gutter-sm py-1 rounded-full bg-light-surface-container text-light-on-surface-variant border border-light-outline-variant text-label-sm">Disembunyikan</span>
                @endunless
              </div>
            </td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant">{{ $job->company }}</td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant">{{ $job->location }}</td>
            <td class="px-gutter-md py-3.5">
              <span class="inline-flex items-center px-gutter-sm py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container text-label-sm">{{ $job->type }}</span>
            </td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant tabular-nums">{{ $job->deadline?->format('d M Y') ?? '-' }}</td>
            <td class="px-gutter-md py-3.5 text-right">
              <div class="inline-flex items-center gap-gutter-sm">
                <a href="{{ route('admin.jobs.edit', $job) }}#formulir-lowongan" class="px-gutter-sm py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary text-label-md hover:bg-light-surface-container-low">Ubah</a>
                <x-admin.delete-form :action="route('admin.jobs.destroy', $job)" :label="$job->title" entity="lowongan" />
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-gutter-md py-gutter-lg text-center text-body-md text-light-on-surface-variant">Belum ada data lowongan.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </section>

  <section id="formulir-lowongan" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
    <h2 class="text-title-lg lg:text-headline-sm text-light-primary">Formulir Tambah / Ubah Lowongan</h2>

    <form method="POST" action="{{ $formAction }}" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md" novalidate>
      @csrf
      @if ($editingJob)
        @method('PUT')
      @endif

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Posisi</span>
        <input type="text" name="title" value="{{ old('title', $editingJob?->title) }}" placeholder="Contoh: Analis Data Junior" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('title') border-light-error @else border-light-outline-variant @enderror">
        @error('title') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Perusahaan</span>
        <input type="text" name="company" value="{{ old('company', $editingJob?->company) }}" placeholder="Contoh: PT Bank Artha Nusantara Tbk" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('company') border-light-error @else border-light-outline-variant @enderror">
        @error('company') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Lokasi</span>
        <input type="text" name="location" value="{{ old('location', $editingJob?->location) }}" placeholder="Contoh: Jakarta Selatan" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('location') border-light-error @else border-light-outline-variant @enderror">
        @error('location') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Jenis Pekerjaan</span>
        <select name="type" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('type') border-light-error @else border-light-outline-variant @enderror">
          @foreach (['Penuh Waktu', 'Magang', 'Paruh Waktu', 'Kontrak'] as $type)
            <option value="{{ $type }}" @selected(old('type', $editingJob?->type) === $type)>{{ $type }}</option>
          @endforeach
        </select>
        @error('type') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Batas Lamaran</span>
        <input type="date" name="deadline" value="{{ old('deadline', $editingJob?->deadline?->format('Y-m-d')) }}" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('deadline') border-light-error @else border-light-outline-variant @enderror">
        @error('deadline') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Status Publikasi</span>
        <select name="is_published" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('is_published') border-light-error @else border-light-outline-variant @enderror">
          <option value="1" @selected($isPublished === '1')>Terbitkan Lowongan</option>
          <option value="0" @selected($isPublished === '0')>Sembunyikan Lowongan</option>
        </select>
        @error('is_published') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="sm:col-span-2 flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Tautan Lamar Luar</span>
        <input type="url" name="apply_url" value="{{ old('apply_url', $editingJob?->apply_url) }}" placeholder="https://karir.perusahaan.co.id" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('apply_url') border-light-error @else border-light-outline-variant @enderror">
        @error('apply_url') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="sm:col-span-2 flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Deskripsi &amp; Kualifikasi</span>
        <textarea name="description" rows="3" placeholder="Tuliskan ringkasan deskripsi pekerjaan dan kualifikasi..." class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('description') border-light-error @else border-light-outline-variant @enderror">{{ old('description', $editingJob?->description) }}</textarea>
        @error('description') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <div class="sm:col-span-2 flex items-center justify-end gap-gutter-sm pt-gutter-sm">
        <a href="{{ route('admin.jobs.index') }}" class="px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface text-label-lg hover:bg-light-surface-container-low">Batal</a>
        <button type="submit" class="px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary text-label-lg hover:bg-light-primary-container">
          {{ $editingJob ? 'Simpan Perubahan' : 'Simpan Lowongan' }}
        </button>
      </div>
    </form>
  </section>
</x-admin.layout>
