<?php

namespace Database\Seeders;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'perluasan-akses-internet-warga-di-kecamatan-banjarsari',
                'title' => 'Perluasan Akses Internet Warga di Kecamatan Banjarsari',
                'excerpt' => 'PT Aira Sagara Abadi bersama PT Trans Hybrid Communication menghadirkan layanan Wifi Dukodu bagi masyarakat Kecamatan Banjarsari, Kabupaten Lebak.',
                'cover' => 'images/news-banjarsari-wifi.png',
                'published_at' => '2026-11-14 09:00:00',
                'content' => [
                    'Layanan internet Wifi Dukodu kini tersedia bagi warga di Kecamatan Banjarsari, Kabupaten Lebak, Banten. Layanan ini dihadirkan oleh PT Aira Sagara Abadi bersama PT Trans Hybrid Communication untuk memperluas akses internet rumah tangga.',
                    'Tim lapangan melakukan survei lokasi, pemasangan perangkat, dan pengujian koneksi sebelum layanan diserahkan kepada pelanggan. Setiap pemasangan dicatat agar proses pemeliharaan berikutnya dapat dilakukan dengan cepat.',
                    'Warga yang berminat dapat mengisi formulir pendaftaran pemasangan di situs ini. Tim akan menghubungi pemohon melalui nomor telepon yang dicantumkan untuk menjadwalkan kunjungan.',
                    'Daftar paket dan tanggal berlaku dapat berubah sewaktu-waktu. Informasi terbaru selalu tersedia di halaman Kerja Sama ISP.',
                ],
            ],
            [
                'slug' => 'penyiapan-perangkat-laptop-untuk-kebutuhan-operasional-mitra',
                'title' => 'Penyiapan Perangkat Laptop untuk Kebutuhan Operasional Mitra',
                'excerpt' => 'Tim pengadaan ASA memeriksa fungsi perangkat keras sebelum unit laptop diserahkan kepada institusi pendidikan dan perkantoran.',
                'cover' => 'images/news-procurement.png',
                'published_at' => '2026-11-04 09:00:00',
                'content' => [
                    'PT Aira Sagara Abadi menyiapkan unit laptop dan perangkat pendukung untuk kebutuhan operasional mitra. Setiap unit melalui pemeriksaan fungsi sebelum dikirim.',
                    'Pemeriksaan mencakup kondisi layar, baterai, penyimpanan, dan konektivitas. Unit yang tidak lolos pemeriksaan diganti sebelum pengiriman.',
                    'Perangkat diserahkan bersama daftar serah terima sehingga mitra dapat mencocokkan jumlah dan kelengkapan unit.',
                ],
            ],
            [
                'slug' => 'pemeliharaan-berkala-jaringan-dan-infrastruktur-kerja-klien',
                'title' => 'Pemeliharaan Berkala Jaringan dan Infrastruktur Kerja Klien',
                'excerpt' => 'Tenaga teknis TI melakukan pengecekan rak jaringan dan stabilitas koneksi guna memastikan aktivitas kerja mitra berjalan lancar setiap hari.',
                'cover' => 'images/news-support.png',
                'published_at' => '2026-10-28 09:00:00',
                'content' => [
                    'Layanan IT Outsourcing PT Aira Sagara Abadi mencakup pemeliharaan jaringan dan infrastruktur di lokasi klien. Teknisi melakukan kunjungan berkala sesuai jadwal yang disepakati.',
                    'Pada setiap kunjungan, teknisi memeriksa rak jaringan, kabel, dan perangkat aktif, lalu mencatat temuan dan tindakan perbaikan.',
                    'Catatan pemeliharaan membantu klien merencanakan penggantian perangkat sebelum terjadi gangguan.',
                    'Klien dapat meminta kunjungan tambahan di luar jadwal bila terjadi gangguan.',
                ],
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(['slug' => $article['slug']], [
                'title' => $article['title'],
                'excerpt' => $article['excerpt'],
                'content_markdown' => implode("\n\n", $article['content']),
                'cover_image_path' => $article['cover'],
                'status' => ArticleStatus::Published,
                'published_at' => $article['published_at'],
            ]);
        }

        Article::query()->updateOrCreate(['slug' => 'rencana-layanan-tahun-depan'], [
            'title' => 'Rencana Layanan Tahun Depan',
            'excerpt' => 'Draf artikel yang belum diterbitkan.',
            'content_markdown' => "Draf ini belum final dan belum tampil di situs publik.\n\nIsi akan dilengkapi sebelum diterbitkan.",
            'cover_image_path' => null,
            'status' => ArticleStatus::Draft,
            'published_at' => null,
        ]);
    }
}
