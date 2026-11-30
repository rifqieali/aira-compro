<section class="border-b border-border bg-surface">
    <div class="container-site grid items-center gap-10 py-10 lg:grid-cols-2 lg:py-20">
        <div>
            <h1 class="type-display text-brand-navy">Layanan Infrastruktur TI, Pengadaan Perangkat, dan Kerja Sama Penyediaan ISP</h1>
            <p class="type-lead mt-5 max-w-xl text-ink-muted">PT Aira Sagara Abadi (ASA) yang berkantor di Pandeglang, Banten menghadirkan solusi teknologi informasi terpadu melalui tiga lini usaha utama bagi mitra bisnis, institusi, dan masyarakat.</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <x-button :href="url('/pengajuan?jenis=mitra')">Ajukan Kerja Sama ISP</x-button>
                <x-button variant="outline" :href="url('/layanan')">Lihat Semua Layanan</x-button>
            </div>
        </div>
        <x-photo-card src="images/hero-infra.png" alt="Dua staf teknis berdiskusi di depan laptop di kantor" caption="Kolaborasi tim teknis infrastruktur jaringan dan layanan TI ASA." radius="rounded-feature" :lazy="false" />
    </div>
</section>
