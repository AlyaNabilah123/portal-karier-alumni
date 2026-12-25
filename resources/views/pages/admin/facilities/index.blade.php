<x-admin.layout title="Kelola Fasilitas">
  @php
    $editingFacility = $editing;
    $formAction = $editingFacility ? route('admin.facilities.update', $editingFacility) : route('admin.facilities.store');
  @endphp

  <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
    <div>
      <h1 class="text-headline-md lg:text-headline-lg text-light-primary">Kelola Fasilitas</h1>
      <p class="text-body-md text-light-on-surface-variant">Kelola daftar fasilitas layanan karier yang tampil di portal.</p>
    </div>
    <a href="{{ route('admin.facilities.index') }}#formulir-fasilitas" class="inline-flex items-center justify-center gap-gutter-sm self-start px-gutter-md py-2.5 rounded bg-light-secondary text-light-on-secondary hover:opacity-90 transition-opacity duration-150">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
      <span class="text-label-lg">Tambah Fasilitas</span>
    </a>
  </header>

  <section class="w-full overflow-x-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-md">
    <table class="w-full text-left border-collapse min-w-max">
      <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
        <tr>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Nama Fasilitas</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">Deskripsi</th>
          <th scope="col" class="px-gutter-md py-3 text-label-md text-light-on-surface-variant">URL Gambar</th>
          <th scope="col" class="px-gutter-md py-3 text-right text-label-md text-light-on-surface-variant">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant">
        @forelse ($facilities as $facility)
          <tr class="hover:bg-light-surface-container-low {{ $editingFacility?->is($facility) ? 'bg-light-surface-container-low' : '' }}">
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface font-medium">{{ $facility->name }}</td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->description ?? '-', 90) }}</td>
            <td class="px-gutter-md py-3.5 text-body-md text-light-on-surface-variant break-all">{{ $facility->image ?? '-' }}</td>
            <td class="px-gutter-md py-3.5 text-right">
              <div class="inline-flex items-center gap-gutter-sm">
                <a href="{{ route('admin.facilities.edit', $facility) }}#formulir-fasilitas" class="px-gutter-sm py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary text-label-md hover:bg-light-surface-container-low">Ubah</a>
                <x-admin.delete-form :action="route('admin.facilities.destroy', $facility)" :label="$facility->name" entity="fasilitas" />
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="px-gutter-md py-gutter-lg text-center text-body-md text-light-on-surface-variant">Belum ada data fasilitas.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </section>

  <section id="formulir-fasilitas" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
    <h2 class="text-title-lg lg:text-headline-sm text-light-primary">Formulir Tambah / Ubah Fasilitas</h2>

    <form method="POST" action="{{ $formAction }}" class="grid grid-cols-1 gap-gutter-md" novalidate>
      @csrf
      @if ($editingFacility)
        @method('PUT')
      @endif

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Nama Fasilitas</span>
        <input type="text" name="name" value="{{ old('name', $editingFacility?->name) }}" placeholder="Contoh: Ruang Konseling Karier" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('name') border-light-error @else border-light-outline-variant @enderror">
        @error('name') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">URL Gambar</span>
        <input type="url" name="image" value="{{ old('image', $editingFacility?->image) }}" placeholder="https://contoh.test/fasilitas.jpg" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('image') border-light-error @else border-light-outline-variant @enderror">
        @error('image') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Deskripsi</span>
        <textarea name="description" rows="4" placeholder="Tuliskan deskripsi singkat fasilitas..." class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('description') border-light-error @else border-light-outline-variant @enderror">{{ old('description', $editingFacility?->description) }}</textarea>
        @error('description') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm">
        <a href="{{ route('admin.facilities.index') }}" class="px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface text-label-lg hover:bg-light-surface-container-low">Batal</a>
        <button type="submit" class="px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary text-label-lg hover:bg-light-primary-container">
          {{ $editingFacility ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}
        </button>
      </div>
    </form>
  </section>
</x-admin.layout>
