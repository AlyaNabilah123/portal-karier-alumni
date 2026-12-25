<x-admin.layout title="Kelola Sambutan & Visi-Misi">
  <header class="flex flex-col gap-gutter-xs">
    <h1 class="text-headline-md lg:text-headline-lg text-light-primary">Kelola Sambutan &amp; Visi-Misi</h1>
    <p class="text-body-md text-light-on-surface-variant">Ubah konten sambutan, visi, dan misi yang tampil di beranda portal.</p>
  </header>

  <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg">
    <form method="POST" action="{{ route('admin.pages.update') }}" class="grid grid-cols-1 gap-gutter-md" novalidate>
      @csrf
      @method('PUT')

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Sambutan Kepala Pusat Karier</span>
        <textarea name="sambutan" rows="5" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('sambutan') border-light-error @else border-light-outline-variant @enderror">{{ old('sambutan', $sambutan) }}</textarea>
        @error('sambutan') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Visi</span>
        <textarea name="visi" rows="3" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('visi') border-light-error @else border-light-outline-variant @enderror">{{ old('visi', $visi) }}</textarea>
        @error('visi') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <label class="flex flex-col gap-gutter-xs">
        <span class="text-label-md text-light-on-surface">Misi</span>
        <textarea name="misi" rows="6" class="rounded border px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary @error('misi') border-light-error @else border-light-outline-variant @enderror">{{ old('misi', $misi) }}</textarea>
        <span class="text-label-sm text-light-on-surface-variant">Tulis satu butir misi per baris.</span>
        @error('misi') <span class="text-label-md text-light-on-error-container">{{ $message }}</span> @enderror
      </label>

      <div class="flex items-center justify-end gap-gutter-sm pt-gutter-sm">
        <button type="submit" class="px-gutter-lg py-2.5 rounded bg-light-primary text-light-on-primary text-label-lg hover:bg-light-primary-container">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </section>
</x-admin.layout>
