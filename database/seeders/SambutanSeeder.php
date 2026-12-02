<?php

namespace Database\Seeders;

use App\Models\Sambutan;
use Illuminate\Database\Seeder;

class SambutanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sambutan::updateOrCreate(
            ['kategori' => 'kepala_dinas'],
            [
                'judul' => 'Sambutan Kepala Dinas Koperasi & UKM Prov. Kalsel',
                'nama_pejabat' => 'Rahmaddin MY',
                'jabatan' => 'Kepala Dinas Koperasi, Usaha Kecil dan Menengah Provinsi Kalimantan Selatan',
                'nip' => null,
                'foto' => null,
                'kutipan' => 'Mewujudkan Koperasi Modern dan UMKM Banua yang Mandiri, Adaptif, dan Berdaya Saing Global Menuju Kalsel Babusalam.',
                'isi' => "Assalamu’alaikum Warahmatullahi Wabarakatuh,\nSalam sejahtera bagi kita semua.\n\nPuji dan syukur senantiasa kita panjatkan ke hadirat Allah SWT, Tuhan Yang Maha Esa, atas limpahan rahmat dan karunia-Nya sehingga portal resmi Balai Pelatihan Koperasi dan Usaha Kecil (Balatkop-UK) Provinsi Kalimantan Selatan ini dapat hadir sebagai sarana informasi, edukasi, dan pelayanan bagi masyarakat luas.\n\nPemerintah Provinsi Kalimantan Selatan berkomitmen kuat untuk terus mendorong transformasi ekonomi daerah yang inklusif dan berkelanjutan. Sektor Koperasi dan Usaha Mikro, Kecil, dan Menengah (UMKM) memegang peranan krusial sebagai pilar ketahanan ekonomi rakyat dan lokomotif penciptaan lapangan kerja di Banua tercinta.\n\nUntuk menghadapi dinamika persaingan pasar yang semakin kompetitif dan era digitalisasi saat ini, peningkatan kapasitas sumber daya manusia aparatur, pengurus koperasi, serta pelaku usaha mikro dan kecil mutlak diperlukan. Di sinilah Balatkop-UK Prov. Kalsel hadir sebagai garda terdepan dalam menyelenggarakan pendidikan, pelatihan terpadu, bimbingan teknis kewirausahaan, serta layanan klinik desain dan pengemasan produk melalui Rumah Kemasan.\n\nKami mengapresiasi langkah proaktif Balatkop-UK Prov. Kalsel dalam memperluas jangkauan layanan secara transparan dan akuntabel melalui portal web ini. Semoga portal ini memberikan manfaat sebesar-besarnya bagi kemajuan gerakan koperasi dan wirausahawan Banua agar semakin naik kelas, mandiri, dan berdaya saing tinggi.\n\nWassalamu’alaikum Warahmatullahi Wabarakatuh.",
                'urutan' => 1,
                'is_active' => true,
            ]
        );

        Sambutan::updateOrCreate(
            ['kategori' => 'kepala_balai'],
            [
                'judul' => 'Sambutan Kepala Balatkop-UK Prov. Kalsel',
                'nama_pejabat' => 'Yuliansyah, S. Sos, MM',
                'jabatan' => 'Kepala Balai Pelatihan Koperasi dan Usaha Kecil Provinsi Kalimantan Selatan',
                'nip' => null,
                'foto' => null,
                'kutipan' => 'Berkomitmen Melayani dengan Hati, Meningkatkan Kompetensi SDM Koperasi dan Menumbuhkan Wirausaha Tangguh di Kalimantan Selatan.',
                'isi' => "Assalamu’alaikum Warahmatullahi Wabarakatuh,\nSelamat datang di portal resmi Balai Pelatihan Koperasi dan Usaha Kecil (Balatkop-UK) Provinsi Kalimantan Selatan.\n\nSebagai Unit Pelaksana Teknis Daerah (UPTD) di bawah naungan Dinas Koperasi dan Usaha Kecil Menengah Provinsi Kalimantan Selatan, Balatkop-UK memiliki mandat dan tanggung jawab mulia dalam meningkatkan kualitas, kompetensi, dan profesionalisme sumber daya manusia di bidang perkoperasian dan usaha kecil di seluruh penjuru Kalimantan Selatan.\n\nMelalui portal informasi ini, kami berupaya menyajikan keterbukaan informasi publik yang transparan, mudah diakses, dan akurat mengenai berbagai program pelatihan vokasi, pembinaan kewirausahaan, layanan pemanfaatan sarana dan fasilitas balai (sewa gedung, aula, dan asrama wisma), serta fasilitasi pengembangan kemasan produk UMKM melalui Rumah Kemasan.\n\nKami senantiasa berbenah dan meningkatkan standar pelayanan terbaik demi memberikan kepuasan maksimal bagi seluruh stakeholder, peserta diklat, serta masyarakat umum. Kritik, saran, dan sinergi yang membangun dari berbagai pihak senantiasa kami nantikan untuk kemajuan bersama.\n\nTerima kasih atas kunjungan dan kepercayaan Anda kepada Balatkop-UK Prov. Kalsel. Mari bersama-sama kita majukan koperasi dan wirausaha lokal demi kemakmuran Banua tercinta.\n\nWassalamu’alaikum Warahmatullahi Wabarakatuh.",
                'urutan' => 2,
                'is_active' => true,
            ]
        );
    }
}

