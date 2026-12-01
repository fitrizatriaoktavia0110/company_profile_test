@extends('layouts.app')

@section('title', $page->meta_title ?? 'Tentang Kami | PT. Durio Indigo')
@if ($page?->meta_description || $siteSettings->site_description)
    @section('meta_description', $page?->meta_description ?? $siteSettings->site_description)
@endif

@section('content')
<main class="w-full pt-[72px] bg-surface min-h-[calc(100vh-72px)]">
      <div class="flex flex-col w-full">
        <!-- 1. PAGE HEADER -->
        <section class="relative w-full bg-primary-container overflow-hidden min-h-[320px] flex items-center">
          <!-- Grayscale Background Photo with Gradient Mask -->
          <div class="absolute inset-0 z-0">
            <img alt="Overhead grayscale monochrome photo of corporate office workspace" class="w-full h-full object-cover filter grayscale contrast-125 opacity-25" src="{{ asset('assets/images/workspace-home-about.jpg') }}">
            <div class="absolute inset-0 bg-linear-to-r from-primary-container via-primary-container/90 to-transparent"></div>
          </div>
          <!-- Slicing Diagonal Chevron Accent (Right Side) -->
          <div class="absolute top-0 right-0 h-full w-[38%] bg-secondary-container hidden md:block z-10 opacity-95" style="clip-path: polygon(32% 0, 100% 0, 100% 100%, 0% 100%);">
            <div class="w-full h-full relative overflow-hidden flex items-end justify-end p-space-xl">
              <span class="font-display-xl text-display-xl text-primary font-black opacity-10 select-none tracking-tighter"> EST. 2010 </span>
            </div>
          </div>
          <!-- Breadcrumb & Header Content -->
          <div class="relative z-20 max-w-[1440px] w-full mx-auto px-margin py-space-xl">
            <nav class="flex items-center gap-space-xs font-label-md text-label-md uppercase tracking-wider text-secondary-container mb-space-sm font-bold">
              <a class="hover:text-white transition-colors" href="{{ url('/') }}">Beranda</a>
              <span class="text-white/40">/</span>
              <span class="text-white">Tentang</span>
            </nav>
            <h1 class="font-display-xl text-display-xl text-on-primary font-extrabold tracking-tight">{{ $hero?->title ?? 'Tentang Kami' }}</h1>
            <div class="w-24 h-1.5 bg-secondary-container mt-space-sm rounded-pill"></div>
          </div>
        </section>
        <!-- 2. SEKSI PROFIL PERUSAHAAN -->
        <section class="w-full bg-surface py-space-2xl">
          <div class="max-w-[1440px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
              <!-- Kolom Kiri -->
              <div class="lg:col-span-5 flex flex-col pr-0 lg:pr-space-xl">
                <span class="font-category-eyebrow text-category-eyebrow uppercase text-secondary font-extrabold tracking-widest mb-space-xs"> PROFIL PERUSAHAAN </span>
                <h2 class="font-headline-lg text-headline-lg text-primary font-bold tracking-tight mb-space-sm">Profil Perusahaan</h2>
                <p class="font-headline-sm text-headline-sm text-on-surface-variant font-semibold mb-space-lg">Sejak 20 Maret 2010 di Medan</p>
                <div class="p-space-lg bg-surface-container-low rounded-xl">
                  <span class="font-label-sm text-label-sm uppercase tracking-widest text-primary font-extrabold block mb-space-xs">Jangkauan Layanan Nasional</span>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">Medan • Jakarta • Bandung • Yogyakarta • Kalimantan • Purbalingga • Jepara</p>
                </div>
              </div>
              <!-- Kolom Kanan (Teks Otentik Brosur) -->
              <div class="lg:col-span-7 flex flex-col gap-space-md">
                <p class="font-body-lg text-body-lg text-on-surface leading-relaxed">Awal support di beberapa perusahaan yang bergerak di bidang perkebunan di wilayah Sumatera, karena kebutuhan semakin meningkat menjadi tantangan untuk PT. Durio Indigo memenuhi kebutuhan tersebut.</p>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">Dengan diresmikan PT. Durio Indigo pada tanggal 20 Maret 2010 di Medan, maka perusahaan ini semakin berkembang dengan meluncurkan berbagai produk aplikasi / program yang dikemas untuk berbagai kebutuhan industri, korporate, pendidikan, retail, edukasi dan pemerintahan.</p>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">Sekarang, PT. Durio Indigo meningkatkan layanannya di berbagai kota di Indonesia antara lain Jakarta, Bandung, Kalimantan, Yogyakarta, Purbalingga, Jepara, dan Medan karena kepercayaan pelanggan adalah kebanggaan kami.</p>
                <!-- Deretan Tag Outline Bersih -->
                <div class="pt-space-md flex flex-wrap gap-space-xs">
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs">ERP</span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs">Web App</span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs">Mobile App</span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs">Android</span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs">iPhone</span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs">MySQL</span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs">PostgreSQL</span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs">Oracle</span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs">UI/UX</span>
                  <span class="px-space-md py-space-xs bg-surface-container text-primary font-label-md text-label-md rounded-xs">Laravel</span>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- 3. SEKSI VISI & MISI (MENIRU HALAMAN BROSUR) -->
        <section class="relative w-full bg-[#131835] text-on-primary py-space-2xl overflow-hidden">
          <!-- Subtle Sky Blue Arch in Top Right Corner -->
          <div class="absolute -top-32 -right-32 w-96 h-96 rounded-pill bg-linear-to-bl from-tertiary-fixed-dim/20 to-transparent blur-2xl pointer-events-none"></div>
          <div class="absolute top-0 right-0 w-80 h-80 rounded-bl-pill bg-tertiary-fixed-dim/5 pointer-events-none"></div>
          <div class="max-w-[1440px] mx-auto px-margin relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
              <!-- Kolom Kiri: Visi -->
              <div class="lg:col-span-5 flex flex-col pr-0 lg:pr-space-lg">
                <div class="flex items-center gap-space-sm mb-space-sm">
                  <span class="w-8 h-1 bg-secondary-container"></span>
                  <span class="font-category-eyebrow text-category-eyebrow uppercase text-secondary-container tracking-widest font-extrabold">Landasan Strategis</span>
                </div>
                <h2 class="font-headline-lg text-headline-lg font-bold text-white mb-space-md">Visi</h2>
                <p class="font-body-lg text-body-lg text-surface-container-high leading-relaxed">Menjadi perusahaan penyelenggara aplikasi terkemuka skala nasional dan internasional yang memenuhi kebutuhan pelanggan dengan jaminan kualitas dan pelayanan yang memuaskan.</p>
              </div>
              <!-- Kolom Kanan: Misi -->
              <div class="lg:col-span-7 flex flex-col">
                <div class="flex items-center gap-space-sm mb-space-sm">
                  <span class="w-8 h-1 bg-secondary-container"></span>
                  <span class="font-category-eyebrow text-category-eyebrow uppercase text-secondary-container tracking-widest font-extrabold">Komitmen Utama</span>
                </div>
                <h2 class="font-headline-lg text-headline-lg font-bold text-white mb-space-lg">Misi</h2>
                <div class="flex flex-col gap-space-lg">
                  <!-- Poin 1 -->
                  <div class="flex items-start gap-space-lg">
                    <span class="font-display-xl text-display-xl text-white font-extrabold leading-none select-none min-w-[48px]"> 1 </span>
                    <p class="font-body-md text-body-md text-surface-container-high leading-relaxed pt-1">Memberikan kualitas layanan terbaik serta didukung dengan berbagai solusi dan inovasi jaringan telekomunikasi dan aplikasi dalam peningkatan layanan bagi pelanggan.</p>
                  </div>
                  <!-- Poin 2 -->
                  <div class="flex items-start gap-space-lg">
                    <span class="font-display-xl text-display-xl text-white font-extrabold leading-none select-none min-w-[48px]"> 2 </span>
                    <p class="font-body-md text-body-md text-surface-container-high leading-relaxed pt-1">Membangun dan mengembangkan aplikasi dan jaringan di seluruh kota-kota di Indonesia dengan teknologi terbaru.</p>
                  </div>
                  <!-- Poin 3 -->
                  <div class="flex items-start gap-space-lg">
                    <span class="font-display-xl text-display-xl text-white font-extrabold leading-none select-none min-w-[48px]"> 3 </span>
                    <p class="font-body-md text-body-md text-surface-container-high leading-relaxed pt-1">Menjadi "pool of talent" di bidang infrastruktur aplikasi dan teknologi informasi untuk mempercepat dalam pencapaian visi.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- 4. SEKSI CORPORATE CULTURE (OTENTIK BROSUR) -->
        <section class="w-full bg-[#0B0F14] text-white py-space-2xl overflow-hidden relative">
          <div class="max-w-[1440px] mx-auto px-margin">
            <!-- Judul Putih Kiri Atas -->
            <div class="mb-space-2xl">
              <h2 class="font-headline-lg text-headline-lg text-white font-extrabold tracking-tight">Corporate Culture</h2>
              <div class="w-16 h-1 bg-secondary-container mt-space-xs"></div>
            </div>
            <!-- Grid Asimetris dengan Ilustrasi Roket di Tengah -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center relative">
              <!-- KIRI ILUSTRASI (3 Nilai) -->
              <div class="lg:col-span-4 flex flex-col justify-between h-full space-y-space-xl">
                <!-- Integrity (Posisi Agak Atas) -->
                <div class="flex flex-col">
                  <h3 class="font-headline-md text-headline-md text-white font-bold mb-space-xs">Integrity</h3>
                  <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed">Always stand on principle, even if you stand alone. I always speak the truth. What I Promise is what I deliver. I only ever make agreements with myself and others that I am willing and intend to keep.</p>
                </div>
                <!-- Accountability (Posisi Tengah) -->
                <div class="flex flex-col">
                  <h3 class="font-headline-md text-headline-md text-white font-bold mb-space-xs">Accountability</h3>
                  <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed">Proud for our mistake. The cleverest of all, in my opinion, is the man who calls himself a fool at least once a month. I will think of, and look at, my work as though it were done by my enemy. If I look at it to admire it, I am lost.</p>
                </div>
                <!-- Collaborate (Posisi Bawah) -->
                <div class="flex flex-col">
                  <h3 class="font-headline-md text-headline-md text-white font-bold mb-space-xs">Collaborate</h3>
                  <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed">None of us is as smart all of u. I create and leverage collective genius in my life that beats with one heart with other; I Believe coming together is a beginning. Keeping together is progress. Working together is success.</p>
                </div>
              </div>
              <!-- TENGAH: ILUSTRASI ROKET & PLANET BERCINCIN BESAR -->
              <div class="lg:col-span-4 flex flex-col items-center justify-center my-space-xl lg:my-0">
                <div class="relative w-full max-w-[380px] flex items-center justify-center p-space-sm">
                  <img alt="ilustrasi roket dan planet bercincin besar" class="w-full h-auto object-contain" src="{{ asset('assets/images/planet.png') }}">
                </div>
              </div>
              <!-- KANAN ILUSTRASI (4 Nilai) -->
              <div class="lg:col-span-4 flex flex-col justify-between h-full space-y-space-lg">
                <!-- Excellence (Posisi Paling Atas) -->
                <div class="flex flex-col">
                  <h3 class="font-headline-md text-headline-md text-white font-bold mb-space-xs">Excellence</h3>
                  <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed">Excelent is doing ordinary things extraordinary well. I've focused on providing the best customer experience possible. I take great care to ensure that all my work will ultimate serve you, rather than our own internal goal or bottom line.</p>
                </div>
                <!-- Fun (Posisi Kedua dari Atas) -->
                <div class="flex flex-col">
                  <h3 class="font-headline-md text-headline-md text-white font-bold mb-space-xs">Fun</h3>
                  <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed">It's kind of fun to do the imposible. I live and work but I do not forget to play, to have fun in life and really enjoy it.</p>
                </div>
                <!-- Passion (Posisi Ketiga) -->
                <div class="flex flex-col">
                  <h3 class="font-headline-md text-headline-md text-white font-bold mb-space-xs">Passion</h3>
                  <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed">If passion drives you, let reason hold the reins. When work, commitment, and pleasure all become one and i will reach that deep well where passion lives, nothing is imposible.</p>
                </div>
                <!-- Speed (Posisi Bawah) -->
                <div class="flex flex-col">
                  <h3 class="font-headline-md text-headline-md text-white font-bold mb-space-xs">Speed</h3>
                  <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed">I know my customer time is valuable, so when they're seeking solutions, they want it right away, I will keep my speed in mind with each new task I will do, I continue to work on making it all done even faster.</p>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- SEKSI CSR PROGRAM -->
        <section class="w-full bg-[#0B0F14] text-white pb-space-2xl overflow-hidden relative">
          <div class="max-w-[1440px] mx-auto px-margin">
            <div class="mb-space-xl">
              <span class="font-label-md text-label-md text-secondary-container font-bold block mb-space-xs">CSR Program</span>
              <h2 class="font-headline-lg text-headline-lg text-secondary-container font-extrabold tracking-tight">Corporate Social Responsibility</h2>
              <div class="w-16 h-1 bg-secondary-container mt-space-xs"></div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-gutter gap-y-space-md">
              <div class="flex flex-col space-y-space-md">
                <p class="font-body-sm text-body-sm text-white leading-relaxed">CSR akan lebih berdampak positif bagi masyarakat, ini akan sangat bergantung dari orientasi dan kapasitas lembaga dan organisasi lain, terutama pemerintah.</p>
                <p class="font-body-sm text-body-sm text-white leading-relaxed">Studi Bank Dunia (Howard Fox, 2002) menunjukkan, peran pemerintah yang terkait dengan CSR meliputi pengembangan kebijakan yang menyehatkan pasar, keikutsertaan sumber daya, dukungan politik bagi pelaku CSR, menciptakan insentif dan peningkatan kemampuan organisasi.</p>
                <p class="font-body-sm text-body-sm text-white leading-relaxed">Untuk Indonesia bisa dibayangkan, pelaksanaan CSR membutuhkan dukungan pemerintah daerah, keputusan hukum, dan jaminan ketertiban sosial. Pemerintah dapat mengambil peran penting tanpa harus melakukan regulasi di tengah hukum dan politik saat ini.</p>
              </div>
              <div class="flex flex-col space-y-space-md">
                <p class="font-body-sm text-body-sm text-white leading-relaxed">Ditengah persoalan kemiskinan dan keterbelakangan yang dialami Indonesia, pemerintah harus berperan sebagai koordinator penanganan krisis melalui CSR. Pemerintah bisa menetapkan bidang-bidang penanganan yang menjadi fokus, dengan memasukkan pihak yang kompeten.</p>
                <p class="font-body-sm text-body-sm text-white leading-relaxed">Setelah itu pemerintah memfasilitasi, mendukung dan memberikan penghargaan bagi kalangan bisnis yang mau terlibat dalam upaya besar ini. Pemerintah juga dapat mengawasi proses interaksi antara pelaku bisnis dan kelompok-kelompok lain agar terjadi interaksi yang adil serta menghindari proses manipulasi satu pihak terhadap pihak lain.</p>
              </div>
            </div>
          </div>
        </section>
        <!-- 5. BANNER CTA NAVY-KUNING -->
        <section class="w-full bg-primary-container text-on-primary py-space-xl">
          <div class="max-w-[1440px] mx-auto px-margin flex flex-col md:flex-row items-center justify-between gap-space-lg">
            <div class="flex flex-col">
              <h3 class="font-headline-lg text-headline-lg font-bold text-white tracking-tight">Punya ide aplikasi? Mari diskusikan.</h3>
              <p class="font-body-md text-body-md text-surface-container-high mt-space-xs">Wujudkan transformasi digital enterprise Anda bersama tim rekayasa teknologi Durio Indigo.</p>
            </div>
            <div class="shrink-0">
              <a class="inline-flex items-center justify-center px-space-xl py-space-md bg-secondary-container hover:bg-secondary-fixed-dim text-primary-container font-label-md text-label-md font-bold uppercase rounded-lg shadow-[0px_4px_0px_#C9A100] transition-all transform hover:-translate-y-0.5" href="{{ url('/kontak') }}">Hubungi Kami</a>
            </div>
          </div>
        </section>
      </div>
    </main>
@endsection
