@php
    $links = [
        ['Beranda', '/', '/'],
        ['Tentang', '/tentang', 'tentang*'],
        ['Layanan', '/layanan', 'layanan*'],
        ['Kerja Sama ISP', '/kerja-sama-isp', 'kerja-sama-isp*'],
        ['Berita', '/berita', 'berita*'],
    ];
    $linkClass = fn (bool $active) => 'inline-flex min-h-11 items-center rounded-control px-3.5 text-sm font-semibold '.($active ? 'bg-brand-blue-soft text-brand-blue' : 'text-ink hover:bg-surface-muted');
@endphp

<header class="border-b border-border bg-surface" x-data="{ open: false }">
    <div class="container-site flex items-center justify-between gap-4 py-3">
        <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-3" aria-label="{{ config('asa.name') }}, ke Beranda">
            <img src="{{ asset('images/logo-asa-mark.png') }}" alt="" width="256" height="195" class="h-10 w-auto">
            <span class="leading-tight">
                <span class="block font-heading text-base font-bold text-ink">{{ config('asa.name') }}</span>
                <span class="block text-xs text-ink-subtle">{{ config('asa.tagline') }}</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Menu utama">
            @foreach ($links as [$label, $path, $pattern])
                <a href="{{ url($path) }}" class="{{ $linkClass(request()->is($pattern)) }}" @if (request()->is($pattern)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <x-button :href="url('/pengajuan?jenis=mitra')" class="ml-2">Ajukan Kerja Sama</x-button>
        </nav>

        <button type="button" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-control border border-border-strong bg-surface-muted px-4 text-sm font-semibold text-ink lg:hidden"
                aria-controls="menu-drawer" aria-expanded="false" :aria-expanded="open.toString()"
                @click="$refs.drawer.showModal(); open = true">Menu</button>
    </div>

    <dialog id="menu-drawer" x-ref="drawer" aria-label="Menu utama"
            class="m-0 ml-auto h-dvh max-h-dvh w-[min(22rem,90vw)] max-w-none bg-surface p-0 text-ink shadow-elevated backdrop:bg-ink/50"
            @close="open = false" @click="if ($event.target === $el) $el.close()">
        <div class="flex h-full flex-col gap-4 overflow-y-auto p-4">
            <div class="flex items-center justify-between gap-3">
                <span class="font-heading text-base font-bold">{{ config('asa.name') }}</span>
                <button type="button" autofocus class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-control bg-brand-navy px-4 text-sm font-semibold text-white" @click="$refs.drawer.close()">Tutup</button>
            </div>
            <nav aria-label="Menu utama" class="flex flex-col gap-1">
                @foreach ($links as [$label, $path, $pattern])
                    <a href="{{ url($path) }}" class="{{ $linkClass(request()->is($pattern)) }}" @if (request()->is($pattern)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <x-button :href="url('/pengajuan?jenis=mitra')" class="mt-auto">Ajukan Kerja Sama / Pasang Wifi</x-button>
        </div>
    </dialog>
</header>
