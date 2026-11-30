@php
    $pages = [
        'Beranda' => '/',
        'Tentang Perusahaan' => '/tentang',
        'Layanan Kami' => '/layanan',
        'Kerja Sama ISP' => '/kerja-sama-isp',
        'Formulir Pengajuan' => '/pengajuan',
        'Berita Perusahaan' => '/berita',
    ];
    $linkClass = 'rounded-tag py-1 text-sm text-border hover:text-white';
@endphp

<footer class="bg-brand-navy text-border">
    <div class="container-site grid gap-10 py-12 md:grid-cols-2 lg:grid-cols-3">
        <div class="flex flex-col gap-4">
            <div class="flex items-center gap-3">
                <span class="rounded-control bg-surface p-1.5"><img src="{{ asset('images/logo-asa-mark.png') }}" alt="" width="256" height="195" loading="lazy" class="h-9 w-auto"></span>
                <span class="leading-tight">
                    <span class="block font-heading text-base font-bold text-white">{{ config('asa.name') }}</span>
                    <span class="block text-xs">{{ config('asa.tagline') }}</span>
                </span>
            </div>
            <p class="max-w-md text-sm">{{ config('asa.description') }}</p>
            <p class="text-xs">Kantor: {{ config('asa.address') }}</p>
        </div>

        <nav aria-labelledby="footer-pages">
            <h2 id="footer-pages" class="font-heading text-sm font-semibold text-accent-cyan-on-dark">Halaman Situs</h2>
            <ul class="mt-3 flex flex-col">
                @foreach ($pages as $label => $path)
                    <li><a href="{{ url($path) }}" class="{{ $linkClass }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div>
            <h2 class="font-heading text-sm font-semibold text-accent-cyan-on-dark">Kontak Resmi</h2>
            <ul class="mt-3 flex flex-col gap-2 text-sm">
                <li>Telepon / WhatsApp: <a href="tel:{{ preg_replace('/\D/', '', config('asa.phone')) }}" class="text-white hover:underline">{{ config('asa.phone') }}</a></li>
                <li>Email: <a href="mailto:{{ config('asa.email') }}" class="text-white hover:underline">{{ config('asa.email') }}</a></li>
                <li>Instagram: {{ config('asa.instagram') }}</li>
                <li class="text-xs">Area layanan Wifi Dukodu saat ini: {{ config('asa.service_area_short') }}</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/15">
        <div class="container-site flex flex-col gap-2 py-5 text-xs sm:flex-row sm:justify-between">
            <p>{{ now()->year }} {{ config('asa.name') }}. Seluruh hak cipta dilindungi.</p>
            <p>Pandeglang, Banten | Infrastruktur TI &amp; Kemitraan ISP</p>
        </div>
    </div>
</footer>
