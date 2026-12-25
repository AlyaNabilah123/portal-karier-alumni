<x-admin.layout title="Dashboard Admin">
  <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
    <div>
      <h1 class="text-headline-md lg:text-headline-lg text-light-primary">Dashboard Admin</h1>
      <p class="text-body-md text-light-on-surface-variant">Ringkasan data lowongan aktif, direktori alumni, dan publikasi berita kampus.</p>
    </div>
    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs self-start px-gutter-md py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary text-label-md hover:bg-light-surface-container-low transition-colors duration-150">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
      <span>Lihat Situs Publik</span>
    </a>
  </header>

  <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md">
      <div class="flex items-center justify-between gap-gutter-md">
        <span class="text-label-lg text-light-on-surface-variant">Lowongan Aktif</span>
        <span class="w-10 h-10 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">work</span>
        </span>
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <p class="font-mono text-[40px] leading-[48px] font-medium text-light-primary tabular-nums">{{ $activeJobsCount }}</p>
        <span class="text-label-md text-light-on-surface-variant">Lowongan terbit dan belum melewati batas lamaran</span>
        <a href="{{ route('admin.jobs.index') }}" class="self-start text-label-md text-light-primary hover:underline">Kelola lowongan &rarr;</a>
      </div>
    </article>

    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md">
      <div class="flex items-center justify-between gap-gutter-md">
        <span class="text-label-lg text-light-on-surface-variant">Total Alumni Terdata</span>
        <span class="w-10 h-10 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">groups</span>
        </span>
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <p class="font-mono text-[40px] leading-[48px] font-medium text-light-primary tabular-nums">{{ $alumniCount }}</p>
        <span class="text-label-md text-light-on-surface-variant">Seluruh profil alumni di sistem</span>
        <a href="{{ route('admin.alumni.index') }}" class="self-start text-label-md text-light-primary hover:underline">Kelola alumni &rarr;</a>
      </div>
    </article>

    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md">
      <div class="flex items-center justify-between gap-gutter-md">
        <span class="text-label-lg text-light-on-surface-variant">Berita &amp; Pengumuman</span>
        <span class="w-10 h-10 rounded bg-light-surface-container-low text-light-primary flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">newspaper</span>
        </span>
      </div>
      <p class="font-mono text-[40px] leading-[48px] font-medium text-light-primary tabular-nums">{{ $postsCount }}</p>
      <span class="text-label-md text-light-on-surface-variant">Total konten berita dan pengumuman</span>
    </article>
  </section>
</x-admin.layout>
