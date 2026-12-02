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
            'font_heading' => 'Plus Jakarta Sans',
            'font_body' => 'Plus Jakarta Sans',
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

        // Blok yang sebelumnya hardcoded di view publik, kini dapat diedit dari admin.
        $contentSections = [
            'beranda' => [
                ['section_key' => 'cta', 'title' => 'Punya ide aplikasi? Mari diskusikan.', 'subtitle' => 'Konsultasikan blueprint kebutuhan transformasi teknologi perusahaan Anda bersama tim spesialis kami.', 'button_text' => 'Hubungi Kami', 'button_url' => '/kontak', 'sort_order' => 2],
            ],
            'tentang' => [
                [
                    'section_key' => 'visi-misi',
                    'title' => 'Landasan Strategis',
                    'subtitle' => 'Komitmen Utama',
                    'content' => "Menjadi perusahaan penyelenggara aplikasi terkemuka skala nasional dan internasional yang memenuhi kebutuhan pelanggan dengan jaminan kualitas dan pelayanan yang memuaskan.\n\nMemberikan kualitas layanan terbaik serta didukung dengan berbagai solusi dan inovasi jaringan telekomunikasi dan aplikasi dalam peningkatan layanan bagi pelanggan.\n\nMembangun dan mengembangkan aplikasi dan jaringan di seluruh kota-kota di Indonesia dengan teknologi terbaru.\n\nMenjadi \"pool of talent\" di bidang infrastruktur aplikasi dan teknologi informasi untuk mempercepat dalam pencapaian visi.",
                    'sort_order' => 2,
                ],
                [
                    'section_key' => 'culture',
                    'title' => 'Corporate Culture',
                    'content' => "Integrity|Always stand on principle, even if you stand alone. I always speak the truth. What I Promise is what I deliver. I only ever make agreements with myself and others that I am willing and intend to keep.\nAccountability|Proud for our mistake. The cleverest of all, in my opinion, is the man who calls himself a fool at least once a month. I will think of, and look at, my work as though it were done by my enemy. If I look at it to admire it, I am lost.\nCollaborate|None of us is as smart all of u. I create and leverage collective genius in my life that beats with one heart with other; I Believe coming together is a beginning. Keeping together is progress. Working together is success.\nExcellence|Excelent is doing ordinary things extraordinary well. I've focused on providing the best customer experience possible. I take great care to ensure that all my work will ultimate serve you, rather than our own internal goal or bottom line.\nFun|It's kind of fun to do the imposible. I live and work but I do not forget to play, to have fun in life and really enjoy it.\nPassion|If passion drives you, let reason hold the reins. When work, commitment, and pleasure all become one and i will reach that deep well where passion lives, nothing is imposible.\nSpeed|I know my customer time is valuable, so when they're seeking solutions, they want it right away, I will keep my speed in mind with each new task I will do, I continue to work on making it all done even faster.",
                    'sort_order' => 3,
                ],
                [
                    'section_key' => 'csr',
                    'title' => 'Corporate Social Responsibility',
                    'subtitle' => 'CSR Program',
                    'content' => "CSR akan lebih berdampak positif bagi masyarakat, ini akan sangat bergantung dari orientasi dan kapasitas lembaga dan organisasi lain, terutama pemerintah.\n\nStudi Bank Dunia (Howard Fox, 2002) menunjukkan, peran pemerintah yang terkait dengan CSR meliputi pengembangan kebijakan yang menyehatkan pasar, keikutsertaan sumber daya, dukungan politik bagi pelaku CSR, menciptakan insentif dan peningkatan kemampuan organisasi.\n\nUntuk Indonesia bisa dibayangkan, pelaksanaan CSR membutuhkan dukungan pemerintah daerah, keputusan hukum, dan jaminan ketertiban sosial. Pemerintah dapat mengambil peran penting tanpa harus melakukan regulasi di tengah hukum dan politik saat ini.\n\nDitengah persoalan kemiskinan dan keterbelakangan yang dialami Indonesia, pemerintah harus berperan sebagai koordinator penanganan krisis melalui CSR. Pemerintah bisa menetapkan bidang-bidang penanganan yang menjadi fokus, dengan memasukkan pihak yang kompeten.\n\nSetelah itu pemerintah memfasilitasi, mendukung dan memberikan penghargaan bagi kalangan bisnis yang mau terlibat dalam upaya besar ini. Pemerintah juga dapat mengawasi proses interaksi antara pelaku bisnis dan kelompok-kelompok lain agar terjadi interaksi yang adil serta menghindari proses manipulasi satu pihak terhadap pihak lain.",
                    'sort_order' => 4,
                ],
                ['section_key' => 'cta', 'title' => 'Punya ide aplikasi? Mari diskusikan.', 'subtitle' => 'Wujudkan transformasi digital enterprise Anda bersama tim rekayasa teknologi Durio Indigo.', 'button_text' => 'Hubungi Kami', 'button_url' => '/kontak', 'sort_order' => 5],
            ],
            'layanan' => [
                ['section_key' => 'cta', 'title' => 'Butuh Solusi Khusus Sesuai Alur Bisnis Anda?', 'subtitle' => 'Kami siap mendiskusikan kebutuhan arsitektur dan rancang bangun sistem bersama tim konsultan kami.', 'button_text' => 'Hubungi Kami', 'button_url' => '/kontak', 'sort_order' => 2],
            ],
            'kontak' => [
                [
                    'section_key' => 'yogyakarta',
                    'title' => 'Yogyakarta',
                    'subtitle' => 'Sentra Rekayasa',
                    'content' => "Jl. Krangan No.44\nCokrodiningratan, Kec. Jetis\nKota Yogyakarta, Daerah Istimewa Yogyakarta 55233",
                    'extra_data' => ['phone' => '0274 2800276'],
                    'sort_order' => 2,
                ],
            ],
        ];

        foreach ($contentSections as $slug => $sections) {
            foreach ($sections as $section) {
                PageSection::create($section + [
                    'page_id' => Page::where('slug', $slug)->value('id'),
                    'is_active' => true,
                ]);
            }
        }

        $services = [
            ['title' => 'ERP Developer', 'slug' => 'erp-developer', 'icon' => 'database', 'short_description' => 'Produk utama kami adalah memberikan layanan sistem operasi berskala besar (erp) untuk perusahaan-perusahaan multinasional di Indonesia.', 'description' => 'Produk utama kami adalah memberikan layanan sistem operasi berskala besar (erp) untuk perusahaan-perusahaan multinasional di Indonesia. Produk yang kami kembangkan adalah Simply Information Plantation yang telah digunakan oleh banyak perusahaan kelapa sawit di Indonesia seperti PT. Herfinta.', 'is_featured' => true],
            ['title' => 'Mobile App Developer', 'slug' => 'mobile-app-developer', 'icon' => 'smartphone', 'short_description' => 'Membangun aplikasi mobile Android dan iOS native sesuai ide dan kebutuhan alur bisnis Anda.', 'description' => 'Jika Anda memiliki ide untuk mengembangkan aplikasi mobile (Android / iOS), kami siap membangun sesuai dengan ide yang Anda miliki. Proses yang kami kerjakan mulai dari perancangan, UI UX Desain hingga proses development aplikasi dan implementasi di lapangan.', 'is_featured' => true],
            ['title' => 'Managed Service', 'slug' => 'managed-service', 'icon' => 'dns', 'short_description' => 'Dukungan pengelolaan, pengawasan, serta perawatan performa infrastruktur IT dan server berkala.', 'description' => 'Kami akan memberikan service berupa dukungan pengelolaan, pengawasan hingga perawatan kinerja perusahaan Anda terutama yang berkaitan dengan servis IT (jaringan, aplikasi, sistem, server, dll).', 'is_featured' => true],
            ['title' => 'IT Consulting', 'slug' => 'it-consulting', 'icon' => 'lightbulb', 'short_description' => 'Konsultasi arsitektur sistem IT, pra-implementasi, mitigasi risiko hingga deployment akhir.', 'description' => 'Kami menawarkan konsultasi untuk permasalahan IT Anda, mulai dari riset masalah, pra implementasi hingga tahap akhir implementasi akan kami pandu hingga selesai.', 'is_featured' => true],
            ['title' => 'Web Developer', 'slug' => 'web-developer', 'icon' => 'code', 'short_description' => 'Pengembangan aplikasi berbasis website terintegrasi API modern dan sistem informasi korporat.', 'description' => 'Selain mobile, kami juga mampu mengembangkan aplikasi berbasis website sesuai dengan kebutuhan Anda dengan teknologi terkini. Aplikasi web ini juga bisa diintegrasikan dengan mobile app melalui API.', 'is_featured' => true],
            ['title' => 'Hosting & Security', 'slug' => 'hosting-security', 'icon' => 'shield', 'short_description' => 'Layanan hosting Windows dan Linux Server, intranet perusahaan, SSL, dan keamanan data.', 'description' => 'Layanan kami meliputi hosting Windows dan Linux Server. Pengembangan server intranet, email server, sertifikat SSL, serta produk khusus email lainnya.', 'is_featured' => true],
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
