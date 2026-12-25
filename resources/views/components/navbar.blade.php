<header x-data="{ open: false }" class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg h-16 lg:h-20 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm min-w-0">
            <div class="w-9 h-9 lg:w-10 lg:h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px] lg:text-[24px]" aria-hidden="true">school</span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-semibold text-[14px] leading-5 lg:text-title-md text-light-primary truncate">Pusat Karier &amp; Alumni</span>
                <span class="text-label-sm text-light-on-surface-variant truncate">Universitas Nusantara Jaya</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-xl">
            <a href="{{ route('home') }}" class="text-label-lg {{ request()->routeIs('home') ? 'text-light-primary border-b-2 border-accent py-1' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-150' }}">Beranda</a>
            <a href="{{ route('jobs.index') }}" class="text-label-lg {{ request()->routeIs('jobs.*') ? 'text-light-primary border-b-2 border-accent py-1' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-150' }}">Lowongan</a>
            <a href="{{ route('alumni.index') }}" class="text-label-lg {{ request()->routeIs('alumni.*') ? 'text-light-primary border-b-2 border-accent py-1' : 'text-light-on-surface-variant hover:text-light-primary transition-colors duration-150' }}">Direktori Alumni</a>
        </nav>

        <div class="hidden lg:flex items-center">
            <a href="{{ route('admin.login') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low transition-colors duration-150">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">admin_panel_settings</span>
                <span class="text-label-lg">Login Admin</span>
            </a>
        </div>

        <button type="button" @click="open = !open" class="lg:hidden inline-flex items-center justify-center w-10 h-10 shrink-0 rounded border border-light-outline-variant text-light-primary" :aria-expanded="open.toString()" aria-controls="menu-mobile" aria-label="Buka menu navigasi">
            <span class="material-symbols-outlined text-[22px]" x-show="!open" aria-hidden="true">menu</span>
            <span class="material-symbols-outlined text-[22px]" x-show="open" x-cloak aria-hidden="true">close</span>
        </button>
    </div>

    <nav id="menu-mobile" x-show="open" x-cloak @click.outside="open = false" class="lg:hidden border-t border-light-outline-variant bg-light-surface px-gutter-md py-gutter-sm">
        <div class="flex flex-col">
            <a href="{{ route('home') }}" class="py-3 text-label-lg {{ request()->routeIs('home') ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant' }}">Beranda</a>
            <a href="{{ route('jobs.index') }}" class="py-3 text-label-lg {{ request()->routeIs('jobs.*') ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant' }} border-t border-light-outline-variant">Lowongan</a>
            <a href="{{ route('alumni.index') }}" class="py-3 text-label-lg {{ request()->routeIs('alumni.*') ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant' }} border-t border-light-outline-variant">Direktori Alumni</a>
            <a href="{{ route('admin.login') }}" class="mt-2 inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">admin_panel_settings</span>
                <span class="text-label-lg">Login Admin</span>
            </a>
        </div>
    </nav>
</header>
