<x-admin.layout title="Kelola Program Studi">
  @php
    $editingProgram = $editing;
    $formAction = $editingProgram ? route('admin.study-programs.update', $editingProgram) : route('admin.study-programs.store');
  @endphp

  <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
    <div>
      <h1 class="text-headline-md lg:text-headline-lg text-light-primary">Kelola Program Studi</h1>
      <p class="text-body-md text-light-on-surface-variant">Kelola daftar program studi yang ditampilkan pada portal.</p>
    </div>
    <a href="{{ route('admin.study-programs.index') }}#formulir-prodi" class="inline-flex items-center justify-center gap-gutter-sm self-start px-gutter-md py-2.5 rounded bg-light-secondary text-light-on-secondary hover:opacity-90 transition-opacity duration-150">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
      <span class="text-label-lg">Tambah Program Studi</span>
    </a>
  </header>

  <section class="w-full overflow-x-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-md">
    <table class="w-full text-left border-collapse min-w-max">
      <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
        <tr>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Nama Program Studi</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Jenjang</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Jumlah Alumni</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Deskripsi</th>
          <th scope="col" class="px-gutter-md py-3 text-right text-label-md text-light-on-surface-variant">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant">
        @forelse ($studyPrograms as $program)
          <tr class="hover:bg-light-surface-container-low {{ $editingProgram?->is($program) ? 'bg-light-surface-container-low' : '' }}">
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface font-medium">{{ $program->name }}</td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant">{{ $program->degree }}</td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant tabular-nums">{{ $program->alumni_count }}</td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($program->description ?? '-', 80) }}</td>
            <td class="px-gutter-md py-3.5 text-right">
              <div class="inline-flex items-center gap-gutter-sm">
                <a href="{{ route('admin.study-programs.edit', $program) }}#formulir-prodi" class="px-gutter-sm py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary text-label-md hover:bg-light-surface-container-low">Ubah</a>
                <x-admin.delete-form :action="route('admin.study-programs.destroy', $program)" :label="$program->name" entity="program studi" />
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="px-gutter-md py-gutter-lg text-center text-body-md text-light-on-surface-variant">Belum ada data program studi.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </section>

  <section id="formulir-prodi" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
    <h2 class="text-title-lg lg:text-headline-sm text-light-primary">Formulir Tambah / Ubah Program Studi</h2>

    <form method="POST" action="{{ $formAction }}" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md" novalidate>
      @csrf
      @if ($editingProgram)
        @method('PUT')
      @endif

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Nama Program Studi</span>
        <input type="text" name="name" value="{{ old('name', $editingProgram?->name) }}" placeholder="Contoh: Informatika" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('name') border-light-error @else border-light-outline-variant @enderror">
        @error('name') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Jenjang</span>
        <input type="text" name="degree" value="{{ old('degree', $editingProgram?->degree) }}" placeholder="Contoh: S1" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('degree') border-light-error @else border-light-outline-variant @enderror">
        @error('degree') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="sm:col-span-2 flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Deskripsi</span>
        <textarea name="description" rows="4" placeholder="Tuliskan deskripsi singkat program studi..." class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('description') border-light-error @else border-light-outline-variant @enderror">{{ old('description', $editingProgram?->description) }}</textarea>
        @error('description') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <div class="sm:col-span-2 flex items-center justify-end gap-gutter-sm pt-gutter-sm">
        <a href="{{ route('admin.study-programs.index') }}" class="px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface text-label-lg hover:bg-light-surface-container-low">Batal</a>
        <button type="submit" class="px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary text-label-lg hover:bg-light-primary-container">
          {{ $editingProgram ? 'Simpan Perubahan' : 'Simpan Program Studi' }}
        </button>
      </div>
    </form>
  </section>
</x-admin.layout>
