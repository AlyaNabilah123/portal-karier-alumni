<x-app-layout :title="'Direktori Alumni - Portal Pusat Karier & Alumni'">
    <main class="flex-1 py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col gap-gutter-sm">
                <h1 class="text-headline-md lg:text-headline-lg text-light-primary">Direktori Alumni</h1>
                <p class="text-body-md lg:text-body-lg text-light-on-surface-variant">Temukan rekam jejak karier lulusan Universitas Nusantara Jaya berdasarkan program studi dan tahun lulus.</p>
            </div>

            <section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg">
                <form method="GET" action="{{ route('alumni.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-gutter-md items-end">
                    <div class="sm:col-span-2 lg:col-span-5 min-w-0">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="text-label-md text-light-on-surface">Cari Nama Alumni</span>
                            <div class="relative flex items-center">
                                <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-[20px]">search</span>
                                <input
                                    type="search"
                                    name="q"
                                    value="{{ $search }}"
                                    placeholder="Ketik nama alumni..."
                                    class="w-full min-w-0 rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                                >
                            </div>
                        </label>
                    </div>
                    <div class="lg:col-span-3 min-w-0">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="text-label-md text-light-on-surface">Program Studi</span>
                            <select name="program_studi" class="w-full min-w-0 rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                                <option value="">Semua Program Studi</option>
                                @foreach ($studyPrograms as $program)
                                    <option value="{{ $program->id }}" @selected($selectedProgram === (string) $program->id)>{{ $program->name }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <div class="lg:col-span-2 min-w-0">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="text-label-md text-light-on-surface">Tahun Lulus</span>
                            <select name="tahun_lulus" class="w-full min-w-0 rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                                <option value="">Semua Tahun</option>
                                @foreach ($graduationYears as $year)
                                    <option value="{{ $year }}" @selected($selectedYear === (string) $year)>{{ $year }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-2">
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-150">
                            <span class="text-label-lg">Terapkan</span>
                        </button>
                    </div>
                </form>
            </section>

            <p class="text-label-md text-light-on-surface-variant tabular-nums -mt-gutter-sm lg:-mt-gutter-md">
                Menampilkan {{ $alumni->count() }} alumni
            </p>

            <section class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-md lg:gap-gutter-lg items-stretch">
                @forelse ($alumni as $person)
                    <article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex items-start sm:items-center gap-gutter-md lg:gap-gutter-lg">
                        @if ($person->photo)
                            <img src="{{ $person->photo }}" alt="Foto {{ $person->name }}" class="w-16 h-16 lg:w-24 lg:h-24 rounded-full object-cover shrink-0 border border-light-outline-variant bg-light-surface-container-low">
                        @else
                            <div class="w-16 h-16 lg:w-24 lg:h-24 rounded-full shrink-0 border border-light-outline-variant bg-light-surface-container-low flex items-center justify-center text-light-primary">
                                <span class="material-symbols-outlined text-[32px] lg:text-[40px]" aria-hidden="true">person</span>
                            </div>
                        @endif
                        <div class="flex flex-col gap-gutter-xs min-w-0">
                            <h2 class="text-title-md lg:text-title-lg text-light-primary break-words">{{ $person->name }}</h2>
                            <p class="text-body-md text-light-on-surface-variant tabular-nums break-words">
                                {{ $person->studyProgram?->name ?? '-' }} • Lulus {{ $person->graduation_year }}
                            </p>
                            <div class="pt-gutter-xs flex items-start gap-gutter-xs text-light-on-surface min-w-0">
                                <span class="material-symbols-outlined text-[20px] text-accent shrink-0 mt-0.5" aria-hidden="true">work</span>
                                <span class="text-body-md min-w-0 break-words">
                                    {{ $person->occupation ?: '-' }}@if($person->company) — {{ $person->company }}@endif
                                </span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="lg:col-span-2 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg text-body-md text-light-on-surface-variant">
                        Tidak ada alumni yang sesuai dengan pencarian atau filter Anda.
                    </div>
                @endforelse
            </section>
        </div>
    </main>
</x-app-layout>
