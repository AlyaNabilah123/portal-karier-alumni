<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard Admin' }} - Portal Pusat Karier & Alumni</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        .material-symbols-outlined { display:inline-block; width:1em; height:1em; line-height:1 !important; box-sizing:content-box; overflow:hidden; white-space:nowrap; direction:ltr; vertical-align:middle; }
        [x-cloak] { display:none !important; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-sans">
    <div x-data="{ open: false }" class="min-h-screen lg:flex">
        <div class="lg:hidden bg-light-primary text-light-on-primary px-gutter-md py-3 flex items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-sm min-w-0">
                <div class="w-9 h-9 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
                </div>
                <div class="min-w-0">
                    <p class="text-title-md truncate">Admin Portal</p>
                    <p class="text-label-sm text-light-on-primary-container truncate">Pusat Karier &amp; Alumni</p>
                </div>
            </div>
            <button type="button" @click="open = !open" class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-on-primary-container/40" :aria-expanded="open.toString()" aria-controls="admin-sidebar" aria-label="Buka menu admin">
                <span class="material-symbols-outlined text-[22px]" x-show="!open" aria-hidden="true">menu</span>
                <span class="material-symbols-outlined text-[22px]" x-show="open" x-cloak aria-hidden="true">close</span>
            </button>
        </div>

        <aside id="admin-sidebar" :class="open ? 'flex' : 'hidden lg:flex'" class="w-full lg:w-64 shrink-0 lg:min-h-screen bg-light-primary text-light-on-primary flex-col justify-between p-gutter-lg">
            <div class="flex flex-col gap-gutter-xl">
                <div class="hidden lg:flex items-center gap-gutter-sm">
                    <div class="w-9 h-9 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-title-md">Admin Portal</span>
                        <span class="text-label-sm text-light-on-primary-container">Pusat Karier &amp; Alumni</span>
                    </div>
                </div>

                <nav aria-label="Menu samping admin" class="flex flex-col gap-gutter-xs">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded {{ request()->routeIs('admin.dashboard') ? 'bg-light-primary-container text-light-on-primary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }} transition-colors duration-150">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
                        <span class="text-label-lg">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.jobs.index') }}" class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded {{ request()->routeIs('admin.jobs.*') ? 'bg-light-primary-container text-light-on-primary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }} transition-colors duration-150">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">work</span>
                        <span class="text-label-lg">Kelola Lowongan</span>
                    </a>
                    <a href="{{ route('admin.alumni.index') }}" class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded {{ request()->routeIs('admin.alumni.*') ? 'bg-light-primary-container text-light-on-primary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }} transition-colors duration-150">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">groups</span>
                        <span class="text-label-lg">Kelola Alumni</span>
                    </a>
                    <a href="{{ route('admin.posts.index') }}" class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded {{ request()->routeIs('admin.posts.*') ? 'bg-light-primary-container text-light-on-primary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }} transition-colors duration-150">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">newspaper</span>
                        <span class="text-label-lg">Berita &amp; Pengumuman</span>
                    </a>
                    <a href="{{ route('admin.study-programs.index') }}" class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded {{ request()->routeIs('admin.study-programs.*') ? 'bg-light-primary-container text-light-on-primary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }} transition-colors duration-150">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
                        <span class="text-label-lg">Kelola Program Studi</span>
                    </a>
                    <a href="{{ route('admin.facilities.index') }}" class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded {{ request()->routeIs('admin.facilities.*') ? 'bg-light-primary-container text-light-on-primary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }} transition-colors duration-150">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">apartment</span>
                        <span class="text-label-lg">Kelola Fasilitas</span>
                    </a>
                    <a href="{{ route('admin.pages.edit') }}" class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded {{ request()->routeIs('admin.pages.*') ? 'bg-light-primary-container text-light-on-primary' : 'text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary' }} transition-colors duration-150">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">description</span>
                        <span class="text-label-lg">Kelola Sambutan &amp; Visi-Misi</span>
                    </a>
                </nav>
            </div>

            <div class="pt-gutter-md mt-gutter-lg border-t border-light-primary-container">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary transition-colors duration-150">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                        <span class="text-label-lg">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 min-w-0 p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            @if (session('status'))
              <div class="flex items-center gap-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-3 text-body-md text-light-primary" role="status">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
                <span>{{ session('status') }}</span>
              </div>
            @endif

            @if (session('error'))
              <div class="flex items-center gap-gutter-sm rounded border border-light-error bg-light-error-container px-gutter-md py-3 text-body-md text-light-on-error-container" role="alert">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">error</span>
                <span>{{ session('error') }}</span>
              </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>


