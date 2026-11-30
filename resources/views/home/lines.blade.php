@php
    $lines = [
        [
            'title' => 'Kerja Sama Penyediaan ISP',
            'description' => 'Kemitraan penyediaan akses internet untuk pelaku usaha lokal dan kawasan permukiman bersama ASA. Salah satu contoh portofolionya adalah layanan Wifi Dukodu bersama PT Trans Hybrid Communication.',
            'image' => 'images/service-isp-wifi.png',
            'alt' => 'Perangkat router dengan kabel jaringan biru di atas meja kayu',
            'caption' => 'Perangkat router dan jaringan fiber',
            'action' => 'Lihat Skema Kerja Sama',
            'href' => '/kerja-sama-isp',
        ],
        [
            'title' => 'Pengadaan Laptop & Komputer',
            'description' => 'Penyediaan unit laptop kerja, komputer desktop, monitor, serta perangkat pendukung siap pakai untuk kebutuhan operasional perkantoran, lembaga pendidikan, dan instansi.',
            'image' => 'images/service-hardware.png',
            'alt' => 'Deretan laptop dan komputer desktop di meja kerja',
            'caption' => 'Perangkat laptop dan komputer kerja',
            'action' => 'Detail Layanan Pengadaan',
            'href' => '/layanan#pengadaan',
        ],
        [
            'title' => 'IT Outsourcing',
            'description' => 'Penempatan dan pengelolaan tenaga teknis teknologi informasi terlatih untuk membantu operasional harian, perawatan perangkat, serta pemeliharaan jaringan di lokasi klien.',
            'image' => 'images/service-outsourcing.png',
            'alt' => 'Teknisi TI membantu seorang pegawai di depan laptop',
            'caption' => 'Dukungan tenaga teknis TI profesional',
            'action' => 'Detail IT Outsourcing',
            'href' => '/layanan#it-outsourcing',
        ],
    ];
@endphp

<section class="container-site py-12 lg:py-20" aria-labelledby="lini-usaha">
    <div class="max-w-3xl">
        <h2 id="lini-usaha" class="type-h2">Tiga Lini Usaha PT Aira Sagara Abadi</h2>
        <p class="mt-2 text-ink-muted">Seluruh bidang usaha disajikan seimbang sesuai struktur layanan resmi perusahaan.</p>
    </div>
    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($lines as $line)
            <article class="flex flex-col overflow-hidden rounded-card border border-border bg-surface" data-line>
                <x-photo-card :src="$line['image']" :alt="$line['alt']" :caption="$line['caption']" radius="rounded-none" :framed="false" class="border-b border-border" />
                <div class="flex flex-1 flex-col gap-3 p-6">
                    <h3 class="type-h3">{{ $line['title'] }}</h3>
                    <p class="text-ink-muted">{{ $line['description'] }}</p>
                    <x-button variant="outline" :href="url($line['href'])" class="mt-auto self-start">{{ $line['action'] }}</x-button>
                </div>
            </article>
        @endforeach
    </div>
</section>
