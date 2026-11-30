<section class="bg-brand-navy text-white" aria-labelledby="kemitraan-isp">
    <div class="container-site grid items-center gap-10 py-12 lg:grid-cols-[1.4fr_1fr] lg:py-20">
        <div>
            <h2 id="kemitraan-isp" class="type-h2">Penjajakan Kemitraan dan Portofolio Kerja Sama ISP</h2>
            <p class="mt-3 max-w-2xl text-border">Calon mitra dapat mempelajari skema kemitraan penyediaan ISP beserta contoh paket referensi di halaman Kerja Sama ISP, atau langsung mengirimkan permohonan melalui formulir daring.</p>
            <p class="mt-4 text-sm font-semibold text-accent-cyan-on-dark">Area layanan portofolio Wifi Dukodu saat ini: {{ $settings->service_area_text }}</p>
        </div>
        <div class="rounded-card border border-white/20 bg-white/5 p-6">
            <h3 class="type-h3">Jalur Pengajuan Daring</h3>
            <p class="mt-2 text-sm text-border">Pilih jalur sesuai kebutuhan Anda melalui formulir resmi PT Aira Sagara Abadi.</p>
            <div class="mt-5 flex flex-col gap-3">
                <x-button :href="url('/pengajuan?jenis=mitra')">Ajukan Kerja Sama ISP</x-button>
                <x-button variant="outline-on-dark" :href="url('/pengajuan?jenis=warga')">Daftar Pasang Wifi</x-button>
            </div>
        </div>
    </div>
</section>
