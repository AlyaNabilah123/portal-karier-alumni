<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Portal Pusat Karier & Alumni' }}</title>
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
<body class="bg-light-background text-light-on-background font-sans">
    <div class="min-h-screen flex flex-col">
        <x-navbar />
        <main class="flex-1">
            {{ $slot }}
        </main>
        <x-footer />
    </div>
</body>
</html>
