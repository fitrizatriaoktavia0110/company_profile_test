<?php

namespace Database\Seeders;

use App\Models\Career;
use App\Models\NavItem;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Portfolio;
use App\Models\PortfolioCustomer;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class InitialContentSeeder extends Seeder
{
    /**
     * Konten awal diambil dari markup statis resources/views/public/*.blade.php.
     */
    public function run(): void
    {
        SiteSetting::create([
            'site_name' => 'PT. Durio Indigo',
            'site_tagline' => 'Take your business to the next level.',
            'site_description' => 'Mitra transformasi digital terkemuka yang menghadirkan solusi perangkat lunak skala enterprise terpercaya, berkinerja tinggi, dan adaptif untuk percepatan pertumbuhan bisnis Anda.',
            'logo_light' => 'assets/images/durioLogo.png',
            'favicon' => 'assets/images/durioLogo.png',
            'contact_email' => 'info@durioindigo.co.id',
            'contact_phone' => '+6261 30002772',
            'office_address' => "Graha Mangatur II\nJl. Kapten Maulana Lubis No. 9\nMedan, Sumatera Utara",
            'google_maps_embed' => 'https://www.google.com/maps/embed?origin=mfe&pb=!1m3!2m1!1s3.589290,98.672182!6i17',
            'footer_text' => '© 2026 PT. Durio Indigo. Hak Cipta Dilindungi Undang-Undang.',
        ]);

        $navItems = [
            ['label' => 'Beranda', 'url' => '/'],
            ['label' => 'Tentang', 'url' => '/tentang'],
            ['label' => 'Layanan', 'url' => '/layanan'],
            ['label' => 'Portofolio', 'url' => '/portofolio'],
            ['label' => 'Karir', 'url' => '/karir'],
            ['label' => 'Hubungi Kami', 'url' => '/kontak'],
        ];

        foreach ($navItems as $i => $item) {
            NavItem::create($item + ['sort_order' => $i + 1]);
        }

        $pages = [
            'beranda' => ['title' => 'Beranda', 'meta_title' => 'Beranda | PT. Durio Indigo', 'meta_description' => 'PT. Durio Indigo membangun ERP, aplikasi web, dan aplikasi mobile untuk perkebunan, pendidikan, pemerintahan, dan bisnis.'],
            'tentang' => ['title' => 'Tentang', 'meta_title' => 'Tentang Kami | PT. Durio Indigo', 'meta_description' => 'Profil PT. Durio Indigo, perusahaan penyelenggara aplikasi sejak 20 Maret 2010 di Medan.'],
            'layanan' => ['title' => 'Layanan', 'meta_title' => 'Layanan Kami | PT. Durio Indigo', 'meta_description' => 'Layanan ERP, mobile app, web, managed service, IT consulting, serta hosting & security.'],
            'portofolio' => ['title' => 'Portofolio', 'meta_title' => 'Portofolio | PT. Durio Indigo', 'meta_description' => 'Produk dan solusi perangkat lunak PT. Durio Indigo: SIP, Absensi Online, Greenschool, Kampusku, Kotaku, Desaku, HRDku, Dokterku, Travel City.'],
            'karir' => ['title' => 'Karir', 'meta_title' => 'Karir | PT. Durio Indigo', 'meta_description' => 'Karir dan kolaborasi bersama tim rekayasa perangkat lunak PT. Durio Indigo di Medan.'],
            'kontak' => ['title' => 'Kontak', 'meta_title' => 'Hubungi Kami | PT. Durio Indigo', 'meta_description' => 'Hubungi PT. Durio Indigo di Medan dan Yogyakarta untuk konsultasi sistem dan pengembangan perangkat lunak.'],
        ];

        foreach ($pages as $slug => $page) {
            Page::create($page + ['slug' => $slug]);
        }

        $heroSections = [
            'beranda' => [
                'title' => 'Take your business to the next level.',
                'subtitle' => 'Kami membangun ERP, aplikasi web, dan aplikasi mobile untuk perkebunan, pendidikan, pemerintahan, dan bisnis.',
                'button_text' => 'Hubungi Kami',
                'button_url' => '/kontak',
            ],
            'tentang' => [
                'title' => 'Tentang Kami',
                'subtitle' => 'Medan • Jakarta • Bandung • Yogyakarta • Kalimantan • Purbalingga • Jepara',
                'content' => 'Dengan diresmikan PT. Durio Indigo pada tanggal 20 Maret 2010 di Medan, maka perusahaan ini semakin berkembang dengan meluncurkan berbagai produk aplikasi / program yang dikemas untuk berbagai kebutuhan industri, korporate, pendidikan, retail, edukasi dan pemerintahan.',
            ],
            'layanan' => [
                'title' => 'Our Services / Layanan Kami',
                'subtitle' => 'PT. Durio Indigo ada dua tipe services, yaitu service produk yang telah kami buat (Simply Information Plantation, Sekolahku, Addku, dll) serta produk custom sesuai dengan pesanan Anda (Absensi, Smartcity, dll).',
            ],
            'portofolio' => [
                'title' => 'OUR PRODUCTS',
                'subtitle' => 'Solusi platform perangkat lunak kelas enterprise yang dirancang khusus untuk efisiensi operasional terintegrasi, skalabilitas data, dan transformasi digital menyeluruh.',
            ],
            'karir' => [
                'title' => 'Karir & Kolaborasi',
                'subtitle' => 'Bergabunglah bersama tim rekayasa perangkat lunak dan solusi enterprise kami di Medan. Bangun ekosistem teknologi yang menggerakkan industri strategis Nusantara.',
            ],
            'kontak' => [
                'title' => 'Contact Us',
                'subtitle' => 'Hubungi tim kami untuk konsultasi arsitektur sistem dan pengembangan perangkat lunak.',
            ],
        ];

        foreach ($heroSections as $slug => $section) {
            PageSection::create($section + [
                'page_id' => Page::where('slug', $slug)->value('id'),
                'section_key' => 'hero',
                'sort_order' => 1,
            ]);
        }

        $services = [
            ['title' => 'ERP Developer', 'slug' => 'erp-developer', 'short_description' => 'Produk utama kami adalah memberikan layanan sistem operasi berskala besar (erp) untuk perusahaan-perusahaan multinasional di Indonesia.', 'description' => 'Produk utama kami adalah memberikan layanan sistem operasi berskala besar (erp) untuk perusahaan-perusahaan multinasional di Indonesia. Produk yang kami kembangkan adalah Simply Information Plantation yang telah digunakan oleh banyak perusahaan kelapa sawit di Indonesia seperti PT. Herfinta.', 'is_featured' => true],
            ['title' => 'Mobile App Developer', 'slug' => 'mobile-app-developer', 'short_description' => 'Membangun aplikasi mobile Android dan iOS native sesuai ide dan kebutuhan alur bisnis Anda.', 'description' => 'Jika Anda memiliki ide untuk mengembangkan aplikasi mobile (Android / iOS), kami siap membangun sesuai dengan ide yang Anda miliki. Proses yang kami kerjakan mulai dari perancangan, UI UX Desain hingga proses development aplikasi dan implementasi di lapangan.', 'is_featured' => true],
            ['title' => 'Managed Service', 'slug' => 'managed-service', 'short_description' => 'Dukungan pengelolaan, pengawasan, serta perawatan performa infrastruktur IT dan server berkala.', 'description' => 'Kami akan memberikan service berupa dukungan pengelolaan, pengawasan hingga perawatan kinerja perusahaan Anda terutama yang berkaitan dengan servis IT (jaringan, aplikasi, sistem, server, dll).', 'is_featured' => true],
            ['title' => 'IT Consulting', 'slug' => 'it-consulting', 'short_description' => 'Konsultasi arsitektur sistem IT, pra-implementasi, mitigasi risiko hingga deployment akhir.', 'description' => 'Kami menawarkan konsultasi untuk permasalahan IT Anda, mulai dari riset masalah, pra implementasi hingga tahap akhir implementasi akan kami pandu hingga selesai.', 'is_featured' => true],
            ['title' => 'Web Developer', 'slug' => 'web-developer', 'short_description' => 'Pengembangan aplikasi berbasis website terintegrasi API modern dan sistem informasi korporat.', 'description' => 'Selain mobile, kami juga mampu mengembangkan aplikasi berbasis website sesuai dengan kebutuhan Anda dengan teknologi terkini. Aplikasi web ini juga bisa diintegrasikan dengan mobile app melalui API.', 'is_featured' => true],
            ['title' => 'Hosting & Security', 'slug' => 'hosting-security', 'short_description' => 'Layanan hosting Windows dan Linux Server, intranet perusahaan, SSL, dan keamanan data.', 'description' => 'Layanan kami meliputi hosting Windows dan Linux Server. Pengembangan server intranet, email server, sertifikat SSL, serta produk khusus email lainnya.', 'is_featured' => true],
        ];

        foreach ($services as $i => $service) {
            Service::create($service + ['sort_order' => $i + 1]);
        }

        $portfolios = [
            ['title' => 'Simply Information Plantation (SIP)', 'slug' => 'sip', 'category' => 'ERP Agro Industry', 'summary' => 'Sistem Manajemen Perusahaan Kelapa Sawit', 'description' => 'Solusi ERP terintegrasi end-to-end yang dirancang khusus untuk mengelola seluruh rantai pasok perkebunan kelapa sawit, mulai dari agronomi tanaman, operasional pabrik kelapa sawit (PMKS), hingga pelaporan neraca keuangan konsolidasi.', 'is_featured' => true],
            ['title' => 'Absensi Online Enterprise', 'slug' => 'absensi-online-enterprise', 'category' => 'Mobile Enterprise Suite', 'summary' => 'Aplikasi absensi mobile pintar dengan verifikasi biometrik dan geofencing presisi tinggi untuk instansi dan korporasi.'],
            ['title' => 'Greenschool', 'slug' => 'greenschool', 'category' => 'Education ERP System', 'summary' => 'Aplikasi ERP untuk pendidikan sekolah, mengintegrasikan seluruh modul saling berhubungan.'],
            ['title' => 'Kampusku', 'slug' => 'kampusku', 'category' => 'Higher Education Platform', 'summary' => 'Sistem Informasi Akademik dan E-Learning Perguruan Tinggi Terpadu', 'description' => 'Infrastruktur digital kampus skala besar yang mengintegrasikan Rencana Studi (KRS), penilaian berkas akreditasi, portal dosen pengampu, serta repositori riset dan perpustakaan digital secara komprehensif.'],
            ['title' => 'Kotaku', 'slug' => 'kotaku', 'category' => 'Smart Governance Platform', 'summary' => 'Platform smart city mobile terintegrasi untuk layanan warga, pelaporan infrastruktur kota, dan pemantauan tata ruang daerah.'],
            ['title' => 'Desaku Apps', 'slug' => 'desaku-apps', 'category' => 'Smartdesa 4.0', 'summary' => 'Aplikasi administrasi dan pelayanan mandiri warga desa.'],
            ['title' => 'HRDku', 'slug' => 'hrdku', 'category' => 'Human Resource Management', 'summary' => 'Sistem manajemen personalia, KPI karyawan, dan penggajian fleksibel.'],
            ['title' => 'Dokterku', 'slug' => 'dokterku', 'category' => 'Digital Healthcare Platform', 'summary' => 'Platform layanan kesehatan digital untuk telekonsultasi dokter dan penjadwalan antrean poliklinik.'],
            ['title' => 'Travel City App', 'slug' => 'travel-city-app', 'category' => 'Tourism & Regional Culture', 'summary' => 'Aplikasi eksplorasi potensi daerah yang memudahkan wisatawan menemukan kuliner khas, destinasi wisata unggulan, kalender agenda/event kebudayaan, serta pemesanan tiket online langsung.'],
        ];

        foreach ($portfolios as $i => $portfolio) {
            Portfolio::create($portfolio + ['sort_order' => $i + 1]);
        }

        $customers = [
            'PT. Herfinta F & P',
            'Klinik Gigi Dentes',
            'Pemkab Bantul',
            'PT. Dharmasyara Lestarindo',
            'PT. Khatulistiwa Sinergi Omnidaya',
            'Yayasan Bunda Siti Banun',
        ];

        foreach ($customers as $i => $name) {
            PortfolioCustomer::create(['company_name' => $name, 'logo' => '', 'sort_order' => $i + 1]);
        }

        Career::create([
            'title' => 'Software Engineer',
            'slug' => 'software-engineer',
            'department' => 'IT',
            'location' => 'Medan',
            'employment_type' => 'Full-time',
            'description' => 'Mengembangkan aplikasi enterprise berbasis web dan mobile untuk klien perkebunan, pendidikan, dan pemerintahan.',
            'requirements' => 'Minimal S1 Teknik Informatika/Sistem Informasi, menguasai PHP/Laravel dan JavaScript, mampu bekerja dalam tim, bersedia ditempatkan di Medan.',
            'application_email' => 'hr@durioindigo.co.id',
            'is_active' => true,
        ]);
    }
}
