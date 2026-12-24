<x-app-layout :title="'Beranda - Portal Pusat Karier & Alumni'">
    <section class="bg-light-primary text-light-on-primary py-gutter-xl lg:py-section">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-7 flex flex-col gap-gutter-md lg:gap-gutter-lg min-w-0">
                <div class="inline-flex items-center gap-gutter-sm self-start max-w-full px-gutter-md py-1.5 rounded-full bg-light-primary-container text-light-on-primary-container">
                    <span class="material-symbols-outlined text-[16px] shrink-0" aria-hidden="true">verified</span>
                    <span class="text-label-sm lg:text-label-md min-w-0 leading-5">Portal Resmi Mahasiswa, Alumni &amp; Mitra Industri</span>
                </div>
                <h1 class="text-display-lg-mobile lg:text-display-lg text-balance">
                    Jembatani Langkah Awal Menuju Karier Profesional Anda
                </h1>
                <p class="text-body-md lg:text-body-lg text-light-on-primary-container max-w-2xl text-pretty">
                    Temukan lowongan kerja terkurasi dari ratusan mitra industri, perluas jejaring melalui direktori alumni, dan ikuti program persiapan karier kampus.
                </p>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm lg:gap-gutter-md pt-gutter-xs">
                    <a href="{{ route('jobs.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded bg-light-secondary text-light-on-secondary hover:opacity-90 transition-opacity duration-150">
                        <span class="text-label-lg">Lihat Lowongan</span>
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('alumni.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded border border-light-on-primary-container text-light-on-primary hover:bg-light-primary-container transition-colors duration-150">
                        <span class="text-label-lg">Jelajahi Alumni</span>
                    </a>
                </div>
            </div>
            <div class="lg:col-span-5">
                <img src="{{ asset('images/hero_campus_career.jpg') }}" alt="Mahasiswa berdiskusi di halaman kampus Universitas Nusantara Jaya" class="w-full h-56 sm:h-72 lg:h-80 object-cover rounded-lg border border-light-primary-container">
            </div>
        </div>
    </section>

    <section class="py-gutter-xl lg:py-section bg-light-background">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="bg-light-surface border border-light-outline-variant rounded-lg p-gutter-md lg:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-xl items-center">
                <div class="lg:col-span-3 flex flex-row lg:flex-col items-center text-left lg:text-center gap-gutter-md">
                    <img src="{{ asset('images/head_of_center.jpg') }}" alt="Dr. Ratna Kusuma, M.Psi., Kepala Pusat Karier dan Alumni" class="w-20 h-20 lg:w-40 lg:h-40 object-cover rounded-full border-2 border-light-primary shrink-0">
                    <div>
                        <p class="text-title-md text-light-primary">Dr. Ratna Kusuma, M.Psi.</p>
                        <p class="text-label-md text-light-on-surface-variant">Kepala Pusat Karier &amp; Alumni</p>
                    </div>
                </div>
                <div class="lg:col-span-9 flex flex-col gap-gutter-sm lg:gap-gutter-md">
                    <h2 class="text-headline-sm lg:text-headline-md text-light-primary">Sambutan Kepala Pusat Karier</h2>
                    <p class="text-body-md lg:text-body-lg text-light-on-surface text-pretty">
                        "{{ $sambutan }}"
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="lowongan-terbaru" class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-sm">
                <div>
                    <h2 class="text-headline-sm lg:text-headline-lg text-light-primary">Lowongan Terbaru</h2>
                    <p class="text-body-md text-light-on-surface-variant">Peluang karier terpilih dari mitra perusahaan nasional dan multinasional.</p>
                </div>
                <a href="{{ route('jobs.index') }}" class="inline-flex items-center gap-gutter-xs text-label-lg text-light-primary hover:underline w-fit">
                    <span>Lihat Semua Lowongan</span>
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md lg:gap-gutter-lg">
                @forelse ($latestJobs as $job)
                    <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-sm">
                            <span class="self-start inline-flex items-center px-gutter-sm py-1 rounded-full {{ $job->type === 'Magang' ? 'bg-light-surface-container-low text-light-primary border border-light-outline-variant' : 'bg-light-secondary-container text-light-on-secondary-container' }}">
                                <span class="text-label-sm">{{ $job->type }}</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="text-title-md lg:text-title-lg text-light-primary">{{ $job->title }}</h3>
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
                            <a href="{{ route('jobs.show', $job) }}" class="text-label-lg text-light-primary hover:underline w-fit">Detail</a>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 lg:col-span-3 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg text-body-md text-light-on-surface-variant">
                        Belum ada lowongan yang tersedia saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-gutter-xl lg:py-section bg-light-background">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
            <div class="lg:col-span-7 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <h2 class="text-headline-sm lg:text-headline-md text-light-primary">Berita Terkini</h2>
                @if ($news->isNotEmpty())
                    @php $featuredNews = $news->first(); @endphp
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden grid grid-cols-1 sm:grid-cols-12">
                        <div class="sm:col-span-5">
                            <img src="{{ asset(ltrim($featuredNews->image ?? '/images/news_career_fair.jpg', '/')) }}" alt="{{ $featuredNews->title }}" class="w-full h-48 sm:h-full sm:min-h-48 object-cover">
                        </div>
                        <div class="sm:col-span-7 p-gutter-md lg:p-gutter-lg flex flex-col justify-between gap-gutter-sm">
                            <div class="flex flex-col gap-gutter-xs">
                                <span class="text-label-md text-light-on-secondary-container">{{ $featuredNews->published_at?->translatedFormat('d F Y') }}</span>
                                <h3 class="text-title-md lg:text-title-lg text-light-primary">{{ $featuredNews->title }}</h3>
                                <p class="text-body-md text-light-on-surface-variant text-pretty">{{ \Illuminate\Support\Str::limit($featuredNews->content, 160) }}</p>
                            </div>
                        </div>
                    </article>

                    @if ($news->count() > 1)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                            @foreach ($news->skip(1) as $item)
                                <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                                    <span class="text-label-md text-light-on-secondary-container">{{ $item->published_at?->translatedFormat('d F Y') }}</span>
                                    <h3 class="text-title-md text-light-primary">{{ $item->title }}</h3>
                                    <p class="text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->content, 90) }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                @else
                    <p class="text-body-md text-light-on-surface-variant">Belum ada berita.</p>
                @endif
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <h2 class="text-headline-sm lg:text-headline-md text-light-primary">Pengumuman</h2>
                <div class="bg-light-surface border border-light-outline-variant rounded-md divide-y divide-light-outline-variant">
                    @forelse ($announcements as $announcement)
                        <div class="p-gutter-md flex flex-col gap-gutter-xs">
                            <span class="text-label-md text-light-on-secondary-container tabular-nums">{{ $announcement->published_at?->translatedFormat('d M Y') }}</span>
                            <h3 class="text-title-md text-light-primary">{{ $announcement->title }}</h3>
                            <p class="text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($announcement->content, 120) }}</p>
                        </div>
                    @empty
                        <div class="p-gutter-md text-body-md text-light-on-surface-variant">Belum ada pengumuman.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-lg">
                <div class="lg:col-span-5 bg-light-primary text-light-on-primary rounded-md p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-sm">
                    <h2 class="text-headline-sm lg:text-headline-md">Visi Kami</h2>
                    <p class="text-body-md lg:text-body-lg text-light-on-primary-container text-pretty">{{ $visi }}</p>
                </div>
                <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-md">
                    <h2 class="text-headline-sm lg:text-headline-md text-light-primary">Misi Kami</h2>
                    <ul class="flex flex-col gap-gutter-sm">
                        @foreach ($misiItems as $misi)
                            <li class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-accent text-[20px] lg:text-[22px] shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <span class="text-body-md text-light-on-surface">{{ $misi }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md lg:gap-gutter-lg">
                <div class="lg:col-span-6 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="text-headline-sm text-light-primary">Program Studi Terhubung</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                        @foreach ($studyPrograms as $program)
                            <div class="p-gutter-sm rounded bg-light-surface text-light-on-surface text-label-lg">{{ $program->name }}</div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-6 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="text-headline-sm text-light-primary">Fasilitas Layanan Karier</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        @foreach ($facilities as $facility)
                            @php
                                $icon = match ($facility->name) {
                                    'Konseling Karier' => 'support_agent',
                                    'Bursa Kerja Kampus' => 'groups',
                                    'Simulasi Wawancara' => 'record_voice_over',
                                    'Ruang Rekrutmen' => 'meeting_room',
                                    default => 'workspace_premium',
                                };
                            @endphp
                            <div class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-light-primary text-[24px] shrink-0" aria-hidden="true">{{ $icon }}</span>
                                <div>
                                    <p class="text-title-md text-light-on-surface">{{ $facility->name }}</p>
                                    <p class="text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>

