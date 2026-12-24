<x-app-layout :title="'Daftar Lowongan - Portal Pusat Karier & Alumni'">
    <main class="flex-1 py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col gap-gutter-sm">
                <h1 class="text-headline-md lg:text-headline-lg text-light-primary">Daftar Lowongan Kerja</h1>
                <p class="text-body-md lg:text-body-lg text-light-on-surface-variant">Cari posisi pekerjaan atau magang sesuai minat dan bidang studi Anda.</p>
            </div>

            <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
                <form method="GET" action="{{ route('jobs.index') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-end">
                    <div class="lg:col-span-6 min-w-0">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="text-label-md text-light-on-surface">Cari Posisi atau Perusahaan</span>
                            <div class="relative flex items-center">
                                <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-[20px]">search</span>
                                <input
                                    type="search"
                                    name="q"
                                    value="{{ $search }}"
                                    placeholder="Contoh: Analis Data, Bank Artha Nusantara..."
                                    class="w-full min-w-0 rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                                >
                            </div>
                        </label>
                    </div>
                    <div class="lg:col-span-4 min-w-0">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="text-label-md text-light-on-surface">Filter Jenis Pekerjaan</span>
                            <select name="jenis" class="w-full min-w-0 rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                                <option value="">Semua Jenis Pekerjaan</option>
                                @foreach ($types as $type)
                                    <option value="{{ $type }}" @selected($selectedType === $type)>{{ $type }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <div class="lg:col-span-2">
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-150">
                            <span class="text-label-lg">Cari</span>
                        </button>
                    </div>
                </form>
                <p class="text-label-md text-light-on-surface-variant tabular-nums">
                    Menampilkan {{ $jobs->count() }} lowongan aktif
                </p>
            </section>

            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @forelse ($jobs as $job)
                    <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-sm">
                            <span class="self-start inline-flex items-center px-gutter-sm py-1 rounded-full {{ $job->type === 'Magang' ? 'bg-light-surface-container-low text-light-primary border border-light-outline-variant' : 'bg-light-secondary-container text-light-on-secondary-container' }}">
                                <span class="text-label-sm">{{ $job->type }}</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h2 class="text-title-md lg:text-title-lg text-light-primary">{{ $job->title }}</h2>
                                <p class="text-body-md text-light-on-surface-variant">{{ $job->company }}</p>
                            </div>
                            <div class="flex items-center gap-gutter-xs text-light-on-surface-variant">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">location_on</span>
                                <span class="text-body-md">{{ $job->location }}</span>
                            </div>
                        </div>
                        <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-xs sm:gap-gutter-md">
                            <span class="text-label-md text-light-on-surface-variant tabular-nums">
                                Batas: {{ $job->deadline ? $job->deadline->translatedFormat('d M Y') : '-' }}
                            </span>
                            <a href="{{ route('jobs.show', $job) }}" class="text-label-lg text-light-primary hover:underline w-fit">Lihat Detail</a>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 lg:col-span-3 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg text-body-md text-light-on-surface-variant">
                        Tidak ada lowongan yang sesuai dengan pencarian atau filter Anda.
                    </div>
                @endforelse
            </section>
        </div>
    </main>
</x-app-layout>
