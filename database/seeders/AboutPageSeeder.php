<?php

namespace Database\Seeders;

use App\Models\AboutPage;
use Illuminate\Database\Seeder;

class AboutPageSeeder extends Seeder
{
    public function run(): void
    {
        AboutPage::updateOrCreate(
            ['id' => 1],
            [
                'hero_title'    => 'Tentang Campus Creative',
                'hero_subtitle' => 'Membangun identitas digital yang kuat, relevan, dan kompetitif untuk pertumbuhan bisnis Anda di era digital.',
                'story_title'   => 'Perjalanan Kami',
                'story_content' => implode("\n\n", [
                    'Didirikan pada tahun 2020 sebagai salah satu unit bisnis dari Campus World, Campus Creative hadir sebagai perusahaan yang bergerak di bidang industri kreatif. Berawal dari kebutuhan individu, komunitas, dan perusahaan akan karya kreatif yang mampu memperkuat identitas serta meningkatkan nilai komunikasi, Campus Creative berkomitmen menghadirkan solusi yang menggabungkan kreativitas, estetika, dan strategi.',
                    'Sejak awal berdiri, Campus Creative berfokus pada pengembangan berbagai layanan kreatif yang dirancang untuk membantu klien membangun citra dan karakter yang kuat. Setiap karya dikembangkan melalui proses yang memperhatikan konsep, kualitas visual, konsistensi pesan, serta kebutuhan audiens yang dituju.',
                    'Seiring pertumbuhan perusahaan, layanan Campus Creative berkembang mencakup desain grafis, branding, produksi konten kreatif, fotografi, videografi, pengelolaan media kreatif, serta berbagai kebutuhan komunikasi visual lainnya. Seluruh layanan tersebut saling terintegrasi untuk membantu klien menciptakan identitas yang kuat dan pengalaman yang berkesan bagi audiens.',
                    'Dengan menggabungkan kreativitas, inovasi, dan pemahaman terhadap tren industri, Campus Creative berkomitmen menjadi mitra kreatif yang terpercaya bagi individu, komunitas, maupun perusahaan. Melalui layanan yang terhubung dalam satu ekosistem kreatif, Campus Creative membantu menghadirkan karya yang relevan, bernilai, dan mampu memberikan dampak positif bagi perkembangan brand maupun organisasi.',
                ]),
                'why_title'   => 'Mengapa Memilih Kami?',
                'why_content' => 'Campus Creative hadir sebagai mitra strategis yang menggabungkan kreativitas, teknologi, dan strategi digital untuk membangun kehadiran online yang kuat. Kami tidak sekadar mengelola akun digital, tetapi merancang pengalaman digital yang menyatu dengan identitas brand, memperkuat visibilitas, dan mendorong pertumbuhan bisnis secara berkelanjutan.',
                'vision_text' => 'Menjadi mitra digital kreatif terpercaya yang membantu bisnis dan individu bertumbuh melalui solusi digital inovatif dan berdampak.',
                'mission_items' => implode("\n", [
                    'Menyediakan layanan digital kreatif yang profesional, inovatif, dan sesuai kebutuhan klien.',
                    'Mengembangkan strategi digital yang efektif untuk meningkatkan visibilitas dan daya saing bisnis.',
                    'Membangun hubungan kolaboratif yang berorientasi pada hasil nyata.',
                    'Terus beradaptasi dengan perkembangan teknologi untuk menghadirkan solusi digital terkini.',
                ]),
                'cta_title'       => 'Siap Mendigitalisasi Bisnis Anda?',
                'cta_subtitle'    => 'Sinergikan kebutuhan digitalisasi proses bisnis, pembuatan platform manajemen data, serta peningkatan jangkauan brand market Anda bersama barisan tim ahli kami sekarang.',
                'cta_button_text' => 'Inisiasi Konsultasi Gratis',
                'cta_button_url'  => 'https://wa.me/62816282136',
            ]
        );
    }
}