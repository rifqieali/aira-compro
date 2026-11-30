@extends('layouts.app')

@section('title', 'Panduan Gaya')
@section('description', 'Panduan komponen antarmuka untuk pengembangan situs PT Aira Sagara Abadi.')

@section('content')
    <div class="container-site flex flex-col gap-12 py-12">
        <h1 class="type-h1">Komponen UI dan State</h1>

        <section class="flex flex-col gap-4" aria-labelledby="sg-buttons">
            <h2 id="sg-buttons" class="type-h2">Tombol dan penanda status</h2>
            <div class="flex flex-wrap gap-3">
                <x-button>Ajukan Kerja Sama ISP</x-button>
                <x-button variant="accent">Daftar Pasang Wifi</x-button>
                <x-button variant="outline">Lihat Semua Layanan</x-button>
                <x-button variant="subtle">Kembali ke Berita</x-button>
                <x-button disabled>Nonaktif</x-button>
                <span class="rounded-control bg-brand-navy p-3"><x-button variant="outline-on-dark">Di latar gelap</x-button></span>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-tag variant="published">Terbit</x-tag>
                <x-tag variant="draft">Draf</x-tag>
                <x-tag variant="danger">Galat Validasi</x-tag>
                <x-tag variant="info">Kerja Sama ISP</x-tag>
                <x-tag>Kec. Banjarsari</x-tag>
            </div>
        </section>

        <section class="grid gap-6 md:grid-cols-2" aria-labelledby="sg-forms">
            <h2 id="sg-forms" class="type-h2 md:col-span-2">Kolom formulir</h2>
            <div class="flex flex-col gap-4 rounded-card border border-border bg-surface p-6">
                <x-input name="sg_nama" label="Nama Lengkap Pemohon" placeholder="Masukkan nama lengkap Anda" required />
                <x-input name="sg_wa" label="Nomor WhatsApp Aktif" value="0812-8450-2210" hint="Hanya angka, boleh diawali +62 atau 08." />
                <x-textarea name="sg_pesan" label="Pesan" />
            </div>
            <div class="flex flex-col gap-4 rounded-card border border-border bg-surface p-6">
                <x-input name="sg_desa" label="Kecamatan / Desa" value="123" error="Galat: isi nama kecamatan dan desa yang valid." required />
                <x-input name="sg_paket" label="Paket Terpilih" value="Dukodu Basic (Rp175.000/bulan)" disabled />
                <x-select name="sg_pilih" label="Jenis"><option>Kerja Sama ISP</option><option>Pendaftaran Warga</option></x-select>
            </div>
        </section>

        <section class="flex flex-col gap-4" aria-labelledby="sg-states">
            <h2 id="sg-states" class="type-h2">State data</h2>
            <div class="grid gap-4 md:grid-cols-3">
                <x-state-empty title="Belum ada data" message="Data akan muncul di sini setelah tersedia." />
                <x-state-loading />
                <x-state-error><x-button variant="outline" :href="route('home')">Kembali ke Beranda</x-button></x-state-error>
            </div>
        </section>

        <section class="flex flex-col gap-4" aria-labelledby="sg-misc">
            <h2 id="sg-misc" class="type-h2">Foto dan judul bagian</h2>
            <x-section-header title="Tiga Lini Usaha" subtitle="Seluruh bidang usaha disajikan seimbang." />
            <x-photo-card class="max-w-xl" src="images/hero-infra.png" alt="Dua orang staf bekerja di depan laptop" caption="Kolaborasi tim teknis infrastruktur jaringan dan layanan TI ASA." />
        </section>
    </div>
@endsection
