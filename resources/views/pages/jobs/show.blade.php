<x-app-layout :title="$job->title . ' - Portal Pusat Karier & Alumni'">
    <main class="flex-1 py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-5xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <div>
                <a href="{{ route('jobs.index') }}" class="inline-flex items-center gap-gutter-xs text-label-lg text-light-primary hover:underline">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Daftar Lowongan</span>
                </a>
            </div>

            <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-xl flex flex-col lg:flex-row lg:items-start lg:justify-between gap-gutter-lg lg:gap-gutter-xl">
                <div class="flex flex-col gap-gutter-sm min-w-0">
                    <span class="self-start inline-flex items-center px-gutter-sm py-1 rounded-full {{ $job->type === 'Magang' ? 'bg-light-surface-container-low text-light-primary border border-light-outline-variant' : 'bg-light-secondary-container text-light-on-secondary-container' }}">
                        <span class="text-label-sm">{{ $job->type }}</span>
                    </span>
                    <h1 class="text-headline-md lg:text-headline-lg text-light-primary break-words">{{ $job->title }}</h1>
                    <p class="text-title-md lg:text-title-lg text-light-on-surface break-words">{{ $job->company }}</p>
                    <div class="flex flex-col sm:flex-row sm:items-center gap-gutter-sm sm:gap-gutter-lg pt-gutter-xs text-light-on-surface-variant">
                        <span class="inline-flex items-center gap-gutter-xs min-w-0">
                            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">location_on</span>
                            <span class="text-body-md min-w-0 break-words">{{ $job->location }}</span>
                        </span>
                        <span class="inline-flex items-center gap-gutter-xs">
                            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">calendar_today</span>
                            <span class="text-body-md tabular-nums">Batas Lamaran: {{ $job->deadline ? $job->deadline->translatedFormat('d M Y') : '-' }}</span>
                        </span>
                    </div>
                </div>

                <div class="flex flex-col items-start lg:items-end gap-gutter-xs shrink-0">
                    @if ($job->apply_url)
                        <a
                            href="{{ $job->apply_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-secondary text-light-on-secondary hover:opacity-90 transition-opacity duration-150 w-full sm:w-auto"
                        >
                            <span class="text-label-lg">Lamar</span>
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">open_in_new</span>
                        </a>
                        <span class="text-label-sm text-light-on-surface-variant">Membuka situs rekrutmen perusahaan</span>
                    @else
                        <span class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-surface-container text-light-on-surface-variant border border-light-outline-variant w-full sm:w-auto">
                            <span class="text-label-lg">Tautan lamaran belum tersedia</span>
                        </span>
                    @endif
                </div>
            </section>

            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-md">
                <h2 class="text-headline-sm text-light-primary">Deskripsi Pekerjaan</h2>
                <div class="text-body-md lg:text-body-lg text-light-on-surface whitespace-pre-line text-pretty max-w-4xl">{{ $job->description }}</div>
            </article>
        </div>
    </main>
</x-app-layout>
