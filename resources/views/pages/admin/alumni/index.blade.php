<x-admin.layout title="Kelola Alumni">
  @php
    $editingAlumni = $editing;
    $formAction = $editingAlumni ? route('admin.alumni.update', $editingAlumni) : route('admin.alumni.store');
    $isVisible = old('is_visible');
    if ($isVisible === null) {
        $isVisible = $editingAlumni ? ($editingAlumni->is_visible ? '1' : '0') : '1';
    }
  @endphp

  <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
    <div>
      <h1 class="text-headline-md lg:text-headline-lg text-light-primary">Kelola Alumni</h1>
      <p class="text-body-md text-light-on-surface-variant">Kelola data alumni dan atur visibilitas profil pada direktori publik.</p>
    </div>
    <a href="{{ route('admin.alumni.index') }}#formulir-alumni" class="inline-flex items-center justify-center gap-gutter-sm self-start px-gutter-md py-2.5 rounded bg-light-secondary text-light-on-secondary hover:opacity-90 transition-opacity duration-150">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">person_add</span>
      <span class="text-label-lg">Tambah Alumni</span>
    </a>
  </header>

  <section class="w-full overflow-x-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-md">
    <table class="w-full text-left border-collapse min-w-max">
      <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
        <tr>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Nama Alumni</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Program Studi</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Lulus</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Pekerjaan &amp; Instansi</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Status Profil</th>
          <th scope="col" class="px-gutter-md py-3 text-right text-label-md text-light-on-surface-variant">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant">
        @forelse ($alumni as $person)
          @php
            $jobInfo = trim(($person->occupation ?? '').' - '.($person->company ?? ''), ' -');
          @endphp
          <tr class="hover:bg-light-surface-container-low {{ $editingAlumni?->is($person) ? 'bg-light-surface-container-low' : '' }}">
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface font-medium">{{ $person->name }}</td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant">{{ $person->studyProgram?->name ?? '-' }}</td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant tabular-nums">{{ $person->graduation_year }}</td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant">{{ $jobInfo !== '' ? $jobInfo : '-' }}</td>
            <td class="px-gutter-md py-3.5">
              @if ($person->is_visible)
                <span class="inline-flex items-center px-gutter-sm py-1 rounded-full bg-light-surface-container-low text-success border border-light-outline-variant text-label-sm">Ditampilkan</span>
              @else
                <span class="inline-flex items-center px-gutter-sm py-1 rounded-full bg-light-surface-container text-light-on-surface-variant border border-light-outline-variant text-label-sm">Disembunyikan</span>
              @endif
            </td>
            <td class="px-gutter-md py-3.5 text-right">
              <div class="inline-flex items-center gap-gutter-sm">
                <a href="{{ route('admin.alumni.edit', $person) }}#formulir-alumni" class="px-gutter-sm py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary text-label-md hover:bg-light-surface-container-low">Ubah</a>
                <x-admin.delete-form :action="route('admin.alumni.destroy', $person)" :label="$person->name" entity="alumni" />
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-gutter-md py-gutter-lg text-center text-body-md text-light-on-surface-variant">Belum ada data alumni.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </section>

  <section id="formulir-alumni" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
    <h2 class="text-title-lg lg:text-headline-sm text-light-primary">Formulir Tambah / Ubah Alumni</h2>

    <form method="POST" action="{{ $formAction }}" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md" novalidate>
      @csrf
      @if ($editingAlumni)
        @method('PUT')
      @endif

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Nama Lengkap</span>
        <input type="text" name="name" value="{{ old('name', $editingAlumni?->name) }}" placeholder="Contoh: Nadia Putri, S.Ds." class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('name') border-light-error @else border-light-outline-variant @enderror">
        @error('name') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Program Studi</span>
        <select name="study_program_id" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('study_program_id') border-light-error @else border-light-outline-variant @enderror">
          <option value="">Pilih program studi</option>
          @foreach ($studyPrograms as $studyProgram)
            <option value="{{ $studyProgram->id }}" @selected((string) old('study_program_id', $editingAlumni?->study_program_id) === (string) $studyProgram->id)>{{ $studyProgram->name }}</option>
          @endforeach
        </select>
        @error('study_program_id') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Tahun Lulus</span>
        <input type="number" name="graduation_year" value="{{ old('graduation_year', $editingAlumni?->graduation_year) }}" placeholder="2023" class="rounded border px-gutter-md py-2.5 text-body-md tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('graduation_year') border-light-error @else border-light-outline-variant @enderror">
        @error('graduation_year') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Pekerjaan Saat Ini</span>
        <input type="text" name="occupation" value="{{ old('occupation', $editingAlumni?->occupation) }}" placeholder="Contoh: Product Designer" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('occupation') border-light-error @else border-light-outline-variant @enderror">
        @error('occupation') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Instansi / Perusahaan</span>
        <input type="text" name="company" value="{{ old('company', $editingAlumni?->company) }}" placeholder="Contoh: PT Edukasi Cerdas Nusantara" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('company') border-light-error @else border-light-outline-variant @enderror">
        @error('company') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">URL Foto</span>
        <input type="url" name="photo" value="{{ old('photo', $editingAlumni?->photo) }}" placeholder="https://contoh.test/foto-alumni.jpg" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('photo') border-light-error @else border-light-outline-variant @enderror">
        @error('photo') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Visibilitas Profil di Direktori</span>
        <select name="is_visible" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('is_visible') border-light-error @else border-light-outline-variant @enderror">
          <option value="1" @selected($isVisible === '1')>Tampilkan Profil</option>
          <option value="0" @selected($isVisible === '0')>Sembunyikan Profil</option>
        </select>
        @error('is_visible') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <div class="sm:col-span-2 flex items-center justify-end gap-gutter-sm pt-gutter-sm">
        <a href="{{ route('admin.alumni.index') }}" class="px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface text-label-lg hover:bg-light-surface-container-low">Batal</a>
        <button type="submit" class="px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary text-label-lg hover:bg-light-primary-container">
          {{ $editingAlumni ? 'Simpan Perubahan' : 'Simpan Data Alumni' }}
        </button>
      </div>
    </form>
  </section>
</x-admin.layout>
