<?php

namespace Database\Seeders;

use App\Models\LandingFeature;
use App\Models\LandingSetting;
use App\Models\LandingShowcase;
use App\Models\LandingStat;
use Illuminate\Database\Seeder;

class LandingContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Settings
        $settings = [
            'hero_badge'           => 'Khusus Perjalanan Berdua',
            'hero_title'           => 'Rencana Seru, Bareng-Bareng.',
            'hero_subtitle'        => 'Susun itinerary harian per sesi Pagi, Siang, dan Malam khusus untuk dua orang. Catat pengeluaran bersama, voting destinasi wishlist, dan simpan kenangan dalam satu tempat.',
            'hero_btn_primary'     => 'Buat Trip Berdua',
            'hero_btn_secondary'   => 'Masuk ke Akun',
            'marquee_destinations' => 'BALI • JOGJA • LOMBOK • RAJA AMPAT • BANDUNG • LABUAN BAJO • MALANG • SURABAYA • UBUD • FLORES',
            'cta_badge'            => 'Gratis untuk Berdua',
            'cta_title'            => 'Siap Rencanakan Trip Berdua Berikutnya?',
            'cta_subtitle'         => 'Buat itinerary perdana dengan partner atau bestie tanpa ribet hitung manual.',
            'cta_btn'              => 'Susun Itinerary Gratis',
            'footer_tagline'       => 'Aplikasi perencanaan itinerary, split budget, wishlist, dan dokumentasi perjalanan khusus untuk dua orang.',
            'footer_email'         => 'adventuretwogo@gmail.com',
            'news_sidebar_ad_html' => '<div class="p-6 bg-[#FF6B9D] text-[#1A1A2E] border-[3px] border-[#1A1A2E] shadow-[4px_4px_0px_#1A1A2E] rounded-xl space-y-4">
    <div class="inline-block px-2.5 py-0.5 bg-white text-[#1A1A2E] border-[2px] border-[#1A1A2E] rounded-lg font-heading font-extrabold text-[10px]">TRIP BERDUA</div>
    <h4 class="font-heading font-extrabold text-lg text-[#1A1A2E]">Rencana Trip Lebih Rapi Berdua</h4>
    <p class="text-xs font-bold text-[#1A1A2E] leading-relaxed">Susun jadwal Pagi, Siang, Malam dan hitung split budget otomatis bersama partner perjalananmu di TwoGo.</p>
    <a href="/register" class="inline-block w-full text-center py-2.5 bg-[#FFE156] hover:bg-[#ffd829] text-[#1A1A2E] border-[3px] border-[#1A1A2E] shadow-[2px_2px_0px_#1A1A2E] rounded-xl font-heading font-extrabold text-xs transition-all">Buat Trip Berdua</a>
</div>',
        ];

        foreach ($settings as $key => $value) {
            LandingSetting::setValue($key, $value);
        }

        // 2. Features (5 core features per README.md)
        $features = [
            [
                'title'       => 'Timeline Fleksibel (Pagi, Siang, Malam)',
                'description' => 'Jadwal dibagi ke sesi santai Pagi, Siang, dan Malam. Lengkap dengan checklist selesai, estimasi biaya, kategori kegiatan, dan tautan Google Maps.',
                'icon'        => '01',
                'bg_color'    => '#00D4AA',
                'text_color'  => '#1A1A2E',
                'order'       => 1,
            ],
            [
                'title'       => 'Budget Tracker & Auto-Settlement',
                'description' => 'Catat pengeluaran per kategori, pantau total budget vs terpakai, dan hitung otomatis siapa bayar ke siapa dengan pembagian rata.',
                'icon'        => '02',
                'bg_color'    => '#FFE156',
                'text_color'  => '#1A1A2E',
                'order'       => 2,
            ],
            [
                'title'       => 'Wishlist & Voting Destinasi',
                'description' => 'Simpan ide wisata atau kuliner sebelum masuk itinerary. Tandai prioritas Wajib Banget, Pengen, atau Kalau Sempat lalu voting berdua.',
                'icon'        => '03',
                'bg_color'    => '#FF6B9D',
                'text_color'  => '#1A1A2E',
                'order'       => 3,
            ],
            [
                'title'       => 'Dokumentasi & Kenangan',
                'description' => 'Unggah foto perjalanan, tulis catatan atau jurnal mini harian, dan simpan rapi sebagai galeri per trip.',
                'icon'        => '04',
                'bg_color'    => '#7B2FF7',
                'text_color'  => '#FFFFFF',
                'order'       => 4,
            ],
            [
                'title'       => 'Pertemanan & Kode Invite 6 Digit',
                'description' => 'Cari sesama pengguna dan undang partner lewat kode invite 6 digit. Anggota tiap trip dibatasi maksimal 2 orang.',
                'icon'        => '05',
                'bg_color'    => '#FFFFFF',
                'text_color'  => '#1A1A2E',
                'order'       => 5,
            ],
        ];

        foreach ($features as $f) {
            LandingFeature::updateOrCreate(['title' => $f['title']], $f);
        }

        // 3. Showcases
        $showcases = [
            [
                'section_badge' => 'Itinerary Builder',
                'title'         => 'Timeline Sesi Pagi, Siang, Malam yang Fleksibel',
                'description'   => 'Susun rencana kegiatan harian tanpa tekanan jam per menit. Setiap destinasi menyimpan estimasi biaya, kategori, dan link Google Maps.',
                'bullet_points' => [
                    'Sesi santai Pagi, Siang, dan Malam per hari perjalanan',
                    'Checklist kegiatan selesai dengan estimasi biaya dan kategori',
                    'Tautan langsung ke Google Maps untuk navigasi di lokasi',
                ],
                'badge_color'   => '#7B2FF7',
                'mockup_type'   => 'itinerary',
                'order'         => 1,
            ],
            [
                'section_badge' => 'Budget & Settlement',
                'title'         => 'Auto-Settlement & Pantau Anggaran Berdua',
                'description'   => 'Catat setiap pengeluaran sesuai kategori dan pembayar. Sistem langsung menghitung selisih split equal agar tidak ada salah hitung sepulang liburan.',
                'bullet_points' => [
                    'Ringkasan total budget vs dana terpakai per trip',
                    'Pencatatan pengeluaran per kategori (Akomodasi, Transportasi, Kuliner)',
                    'Kalkulasi otomatis siapa bayar ke siapa berdasarkan split equal',
                ],
                'badge_color'   => '#00D4AA',
                'mockup_type'   => 'budget',
                'order'         => 2,
            ],
        ];

        foreach ($showcases as $s) {
            LandingShowcase::updateOrCreate(['title' => $s['title']], $s);
        }

        // 4. Stats (metrics kept as-is per user instruction; contrast fixed on #FF6B9D)
        $stats = [
            [
                'number'     => '15.000+',
                'label'      => 'Itinerary Dibuat',
                'bg_color'   => '#FFE156',
                'text_color' => '#1A1A2E',
                'order'      => 1,
            ],
            [
                'number'     => '500+',
                'label'      => 'Destinasi Populer',
                'bg_color'   => '#00D4AA',
                'text_color' => '#1A1A2E',
                'order'      => 2,
            ],
            [
                'number'     => '4.9 ★',
                'label'      => 'Rating Kepuasan',
                'bg_color'   => '#FF6B9D',
                'text_color' => '#1A1A2E',
                'order'      => 3,
            ],
            [
                'number'     => '28.000+',
                'label'      => 'Trip Selesai',
                'bg_color'   => '#7B2FF7',
                'text_color' => '#FFFFFF',
                'order'      => 4,
            ],
        ];

        foreach ($stats as $st) {
            LandingStat::updateOrCreate(['label' => $st['label']], $st);
        }
    }
}
