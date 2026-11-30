<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo :title="trim($__env->yieldContent('title'))" :description="trim($__env->yieldContent('description'))" :image="trim($__env->yieldContent('og_image'))" :type="trim($__env->yieldContent('og_type', 'website'))" />
    @yield('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col">
    <a href="#konten" class="sr-only rounded-control bg-brand-navy px-4 py-2 text-white focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50">Lewati ke konten</a>
    <x-navbar />
    <main id="konten" class="flex-1">
        @yield('content')
    </main>
    <x-footer />
    @stack('scripts')
</body>
</html>
