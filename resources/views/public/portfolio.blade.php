@extends('layouts.app')

@section('title', 'Portofolio | PT. Durio Indigo')

@section('content')
<main class="w-full pt-[72px] bg-surface min-h-[calc(100vh-72px)]">
      <div class="flex flex-col w-full selection:bg-secondary-container selection:text-primary">
        <!-- 1. PAGE HEADER -->
        <section class="relative bg-tertiary text-on-primary py-space-2xl overflow-hidden">
          <!-- Glowing Soft Blue Podium Accent from Brochure -->
          <div class="absolute -bottom-24 left-1/2 -translate-x-1/2 w-[850px] h-[260px] bg-tertiary-fixed-dim/20 rounded-pill blur-3xl pointer-events-none"></div>
          <div class="absolute top-0 right-0 w-96 h-96 bg-primary-container/40 rounded-pill blur-3xl pointer-events-none"></div>
          <div class="relative max-w-[1280px] mx-auto px-margin flex flex-col items-center text-center">
            <span class="font-category-eyebrow text-category-eyebrow text-secondary-container uppercase tracking-widest mb-space-sm">Portfolio &amp; Solutions</span>
            <h1 class="font-display-xl text-display-xl tracking-tight text-on-primary font-extrabold uppercase">OUR PRODUCTS</h1>
            <div class="w-20 h-1.5 bg-secondary-container mt-space-md mb-space-lg rounded-pill"></div>
            <p class="font-body-lg text-body-lg text-surface-container-high max-w-2xl">Solusi platform perangkat lunak kelas enterprise yang dirancang khusus untuk efisiensi operasional terintegrasi, skalabilitas data, dan transformasi digital menyeluruh.</p>
            <!-- Technical Filter Tabs -->
            <div class="mt-space-xl flex flex-wrap items-center justify-center gap-space-sm">
              <span class="px-space-md py-space-xs rounded-xs bg-surface-container-lowest text-primary font-label-md text-label-md">Semua Solusi</span>
              <span class="px-space-md py-space-xs rounded-xs bg-surface-container-highest/20 text-surface-container-high font-label-md text-label-md hover:bg-surface-container-highest/30 transition-colors cursor-pointer">Enterprise &amp; Agrikultur</span>
              <span class="px-space-md py-space-xs rounded-xs bg-surface-container-highest/20 text-surface-container-high font-label-md text-label-md hover:bg-surface-container-highest/30 transition-colors cursor-pointer">Pendidikan &amp; Kampus</span>
              <span class="px-space-md py-space-xs rounded-xs bg-surface-container-highest/20 text-surface-container-high font-label-md text-label-md hover:bg-surface-container-highest/30 transition-colors cursor-pointer">Smart City &amp; Desa</span>
              <span class="px-space-md py-space-xs rounded-xs bg-surface-container-highest/20 text-surface-container-high font-label-md text-label-md hover:bg-surface-container-highest/30 transition-colors cursor-pointer">Healthcare</span>
            </div>
          </div>
        </section>
        <!-- PRODUK 1: SIMPLY INFORMATION PLANTATION (SIP) -->
        <section class="bg-tertiary text-on-primary py-space-2xl border-t border-white/5 relative overflow-hidden">
          <div class="max-w-[1280px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
              <!-- Info Column -->
              <div class="lg:col-span-5 flex flex-col items-start">
                <div class="flex items-center gap-space-sm mb-space-md">
                  <div class="w-12 h-12 rounded-xl bg-surface-container-lowest/10 p-2 flex items-center justify-center">
                    <svg class="w-full h-full text-secondary-container" fill="currentColor" viewBox="0 0 32 32">
                      <path d="M16 2C9.37 2 4 7.37 4 14c0 4.24 2.22 7.97 5.56 10.1.4.25.64.69.64 1.16V28c0 1.1.9 2 2 2h7.6c1.1 0 2-.9 2-2v-2.74c0-.47.24-.91.64-1.16C25.78 21.97 28 18.24 28 14c0-6.63-5.37-12-12-12zm-3 18c-2.76 0-5-2.24-5-5s4-7 8-9c-1 3-1 6 1 8 1.41 1.41 1.41 3.59 0 5-1.07 1.07-2.53 1.6-4 1.6z"></path>
                    </svg>
                  </div>
                  <div>
                    <span class="font-label-sm text-label-sm text-secondary-container tracking-wider uppercase block">ERP AGRO INDUSTRY</span>
                    <span class="font-headline-sm text-headline-sm font-bold text-on-primary">SIP Platform</span>
                  </div>
                </div>
                <h2 class="font-headline-lg text-headline-lg font-bold text-on-primary leading-tight mb-space-xs">Simply Information Plantation (SIP)</h2>
                <p class="font-headline-sm text-headline-sm text-secondary-container mb-space-md font-semibold">Sistem Manajemen Perusahaan Kelapa Sawit</p>
                <p class="font-body-md text-body-md text-surface-container-high mb-space-lg">Solusi ERP terintegrasi end-to-end yang dirancang khusus untuk mengelola seluruh rantai pasok perkebunan kelapa sawit, mulai dari agronomi tanaman, operasional pabrik kelapa sawit (PMKS), hingga pelaporan neraca keuangan konsolidasi.</p>
                <!-- 9 Modul dengan centang hijau -->
                <div class="grid grid-cols-2 gap-x-space-md gap-y-space-sm w-full mb-space-xl">
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-400 text-lg">check_circle</span>
                    <span class="font-body-sm text-body-sm text-surface-container-lowest font-medium">Produksi Kebun</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-400 text-lg">check_circle</span>
                    <span class="font-body-sm text-body-sm text-surface-container-lowest font-medium">Produksi PMKS</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-400 text-lg">check_circle</span>
                    <span class="font-body-sm text-body-sm text-surface-container-lowest font-medium">Keuangan</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-400 text-lg">check_circle</span>
                    <span class="font-body-sm text-body-sm text-surface-container-lowest font-medium">Procurement</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-400 text-lg">check_circle</span>
                    <span class="font-body-sm text-body-sm text-surface-container-lowest font-medium">Warehouse</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-400 text-lg">check_circle</span>
                    <span class="font-body-sm text-body-sm text-surface-container-lowest font-medium">Transport</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-400 text-lg">check_circle</span>
                    <span class="font-body-sm text-body-sm text-surface-container-lowest font-medium">HRD</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-400 text-lg">check_circle</span>
                    <span class="font-body-sm text-body-sm text-surface-container-lowest font-medium">Budgeting</span>
                  </div>
                  <div class="flex items-center gap-space-xs col-span-2">
                    <span class="material-symbols-outlined text-green-400 text-lg">check_circle</span>
                    <span class="font-body-sm text-body-sm text-surface-container-lowest font-medium">Labor Payroll</span>
                  </div>
                </div>
                <a class="inline-flex items-center gap-space-xs px-space-xl py-space-sm bg-green-600 hover:bg-green-500 text-on-primary font-label-md text-label-md rounded-xs font-bold transition-all shadow-md" href="{{ url('/kontak') }}">
                  <span>Jadwalkan Demo SIP</span>
                  <span class="material-symbols-outlined text-base">arrow_forward</span>
                </a>
              </div>
              <!-- Large Dual Monitor Mockup -->
              <div class="lg:col-span-7 relative flex items-center justify-center py-space-md">
                <div class="relative w-full max-w-2xl transform lg:rotate-1 hover:rotate-0 transition-transform duration-500">
                  <!-- Back Monitor / Secondary -->
                  <div class="absolute -top-6 -right-4 w-[85%] bg-surface-container-highest/20 rounded-xl p-3 shadow-2xl border border-white/10 hidden sm:block">
                    <div class="h-5 bg-surface-container-high/30 rounded-t-xs flex items-center px-3 gap-1 mb-2">
                      <div class="w-2 h-2 rounded-pill bg-red-400"></div>
                      <div class="w-2 h-2 rounded-pill bg-yellow-400"></div>
                      <div class="w-2 h-2 rounded-pill bg-green-400"></div>
                    </div>
                    <div class="h-64 bg-primary-container rounded-xs p-4 flex flex-col gap-3">
                      <div class="h-6 w-1/3 bg-white/10 rounded-xs"></div>
                      <div class="grid grid-cols-3 gap-3">
                        <div class="h-16 bg-white/5 rounded-xs"></div>
                        <div class="h-16 bg-white/5 rounded-xs"></div>
                        <div class="h-16 bg-white/5 rounded-xs"></div>
                      </div>
                      <div class="h-32 bg-white/5 rounded-xs w-full"></div>
                    </div>
                  </div>
                  <!-- Main Primary Monitor -->
                  <div class="relative z-10 w-full bg-surface-container-lowest/10 backdrop-blur-md rounded-xl p-4 shadow-2xl border border-white/20">
                    <div class="h-7 bg-tertiary-container rounded-t-lg flex items-center justify-between px-4 mb-3">
                      <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-pill bg-red-500/80"></span>
                        <span class="w-2.5 h-2.5 rounded-pill bg-amber-500/80"></span>
                        <span class="w-2.5 h-2.5 rounded-pill bg-emerald-500/80"></span>
                      </div>
                      <span class="font-label-sm text-label-sm text-surface-container-high/60 tracking-wider">SIP - Enterprise Agronomy &amp; Mill Suite</span>
                      <span class="font-label-sm text-label-sm text-secondary-container">CONNECTED</span>
                    </div>
                    <!-- Realistic dark UI dashboard without fake numbers -->
                    <div class="bg-primary-container rounded-lg p-5 flex flex-col gap-4 text-on-primary">
                      <div class="flex items-center justify-between pb-3 border-b border-white/10">
                        <div class="flex items-center gap-3">
                          <div class="w-8 h-8 rounded-xs bg-secondary-container text-primary flex items-center justify-center font-bold">SIP</div>
                          <div>
                            <div class="font-label-md text-label-md font-bold">PT. Perkebunan Nusantara Dashboard</div>
                            <div class="font-body-sm text-body-sm text-surface-container-high">Regional Divisi 1 • Status Sinkronisasi Real-time</div>
                          </div>
                        </div>
                        <div class="flex gap-2">
                          <span class="px-3 py-1 bg-white/10 rounded-xs font-label-sm text-label-sm">Kebun Afdeling</span>
                          <span class="px-3 py-1 bg-secondary-container text-primary rounded-xs font-label-sm text-label-sm font-bold">Pabrik PMKS</span>
                        </div>
                      </div>
                      <div class="grid grid-cols-4 gap-3">
                        <div class="bg-white/5 rounded-xs p-3">
                          <div class="font-body-sm text-body-sm text-surface-container-high">Aliran Bahan Baku TBS</div>
                          <div class="w-full bg-white/10 h-2 rounded-xs mt-3">
                            <div class="bg-secondary-container h-2 rounded-xs w-3/4"></div>
                          </div>
                        </div>
                        <div class="bg-white/5 rounded-xs p-3">
                          <div class="font-body-sm text-body-sm text-surface-container-high">Efisiensi Ekstraksi Minyak</div>
                          <div class="w-full bg-white/10 h-2 rounded-xs mt-3">
                            <div class="bg-green-400 h-2 rounded-xs w-4/5"></div>
                          </div>
                        </div>
                        <div class="bg-white/5 rounded-xs p-3">
                          <div class="font-body-sm text-body-sm text-surface-container-high">Logistik &amp; Armada Tangki</div>
                          <div class="w-full bg-white/10 h-2 rounded-xs mt-3">
                            <div class="bg-blue-400 h-2 rounded-xs w-2/3"></div>
                          </div>
                        </div>
                        <div class="bg-white/5 rounded-xs p-3">
                          <div class="font-body-sm text-body-sm text-surface-container-high">Kepatuhan Mandor &amp; Divisi</div>
                          <div class="w-full bg-white/10 h-2 rounded-xs mt-3">
                            <div class="bg-yellow-400 h-2 rounded-xs w-5/6"></div>
                          </div>
                        </div>
                      </div>
                      <!-- Schematic Flow Bars -->
                      <div class="bg-white/5 rounded-lg p-4">
                        <div class="font-label-md text-label-md font-bold mb-3">Monitoring Proses Terintegrasi PMKS</div>
                        <div class="flex flex-col gap-2">
                          <div class="flex items-center justify-between text-surface-container-high font-body-sm text-body-sm">
                            <span>Jembatan Timbang &amp; Sortasi</span>
                            <span class="text-green-400 font-semibold">Aktif Optimal</span>
                          </div>
                          <div class="w-full bg-white/10 h-1.5 rounded-xs">
                            <div class="bg-green-400 h-1.5 rounded-xs w-full"></div>
                          </div>
                          <div class="flex items-center justify-between text-surface-container-high font-body-sm text-body-sm mt-1">
                            <span>Sterilizer &amp; Thresher Unit</span>
                            <span class="text-green-400 font-semibold">Operasional Normal</span>
                          </div>
                          <div class="w-full bg-white/10 h-1.5 rounded-xs">
                            <div class="bg-green-400 h-1.5 rounded-xs w-11/12"></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- Stand Base -->
                  <div class="w-32 h-6 bg-surface-container-highest/20 mx-auto rounded-b-lg"></div>
                  <div class="w-56 h-2 bg-surface-container-highest/30 mx-auto rounded-pill"></div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- PRODUK 2: ABSENSI ONLINE ENTERPRISE -->
        <section class="bg-[#29A8E0] text-on-primary py-space-2xl relative overflow-hidden">
          <div class="max-w-[1280px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
              <!-- Mockup iPhone BESAR di Kiri -->
              <div class="lg:col-span-6 flex justify-center order-2 lg:order-1">
                <div class="w-80 sm:w-96 bg-primary rounded-[44px] p-3 shadow-2xl border-4 border-white/30 transform -rotate-2 hover:rotate-0 transition-transform duration-500">
                  <!-- Dynamic Island / Speaker -->
                  <div class="w-32 h-5 bg-black mx-auto rounded-pill mb-3 flex items-center justify-center">
                    <div class="w-3 h-3 rounded-pill bg-white/10"></div>
                  </div>
                  <!-- Screen Area -->
                  <div class="bg-surface-container-lowest text-primary rounded-[34px] p-5 flex flex-col justify-between min-h-[580px]">
                    <div>
                      <div class="flex justify-between items-center mb-6">
                        <div>
                          <span class="font-label-sm text-label-sm text-on-surface-variant block uppercase tracking-wider">Aplikasi Presensi</span>
                          <span class="font-headline-sm text-headline-sm font-bold text-primary">Durio Attendance</span>
                        </div>
                        <div class="w-10 h-10 rounded-pill bg-blue-50 flex items-center justify-center">
                          <span class="material-symbols-outlined text-primary">fingerprint</span>
                        </div>
                      </div>
                      <!-- Geofence Badge Box -->
                      <div class="bg-surface-container-low rounded-xl p-3 mb-6 flex items-center gap-3">
                        <span class="material-symbols-outlined text-[#29A8E0]">my_location</span>
                        <div>
                          <div class="font-label-md text-label-md font-bold text-primary">Radius Kantor Pusat</div>
                          <div class="font-body-sm text-body-sm text-on-surface-variant">Akurasi GPS Presisi Terverifikasi</div>
                        </div>
                      </div>
                      <!-- Camera Biometric Visual -->
                      <div class="w-full h-44 bg-surface-container rounded-xl flex flex-col items-center justify-center relative overflow-hidden mb-6">
                        <div class="w-24 h-24 rounded-pill border-2 border-dashed border-[#29A8E0] flex items-center justify-center">
                          <span class="material-symbols-outlined text-5xl text-on-surface-variant">face</span>
                        </div>
                        <span class="font-label-sm text-label-sm text-on-surface-variant mt-2">Deteksi Wajah Biometrik</span>
                      </div>
                    </div>
                    <!-- Tombol Asli Brosur: Hijau, Kuning, Merah -->
                    <div class="flex flex-col gap-3">
                      <button class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-label-md text-label-md font-bold uppercase tracking-wider flex items-center justify-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined">login</span>
                        <span>Absen Masuk</span>
                      </button>
                      <button class="w-full py-3.5 bg-amber-500 hover:bg-amber-600 text-primary font-label-md text-label-md font-bold uppercase tracking-wider flex items-center justify-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined">pause_circle</span>
                        <span>Absen Istirahat</span>
                      </button>
                      <button class="w-full py-3.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl font-label-md text-label-md font-bold uppercase tracking-wider flex items-center justify-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined">logout</span>
                        <span>Absen Pulang</span>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Info Column di Kanan -->
              <div class="lg:col-span-6 flex flex-col items-start order-1 lg:order-2">
                <span class="px-space-md py-space-xs rounded-xs bg-white/20 text-on-primary font-label-sm text-label-sm uppercase tracking-wider mb-space-sm font-bold"> MOBILE ENTERPRISE SUITE </span>
                <h2 class="font-headline-lg text-headline-lg font-bold text-white mb-space-xs">Absensi Online Enterprise</h2>
                <p class="font-body-lg text-body-lg text-white/90 mb-space-lg leading-relaxed">Aplikasi absensi mobile pintar dengan verifikasi biometrik dan geofencing presisi tinggi untuk instansi dan korporasi.</p>
                <!-- Fitur Bercentang -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm w-full mb-space-xl">
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Absen Masuk &amp; Pulang Otomatis</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Rekap Lembur Terintegrasi</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Location Based Geofencing GPS</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Report Izin &amp; Approval Bertingkat</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Pengajuan Izin &amp; Cuti</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Selfie Biometrik</span>
                  </div>
                  <div class="flex items-center gap-space-xs sm:col-span-2">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Report Absen Otomatis</span>
                  </div>
                </div>
                <a class="inline-flex items-center gap-space-xs px-space-xl py-space-sm bg-primary text-on-primary font-label-md text-label-md rounded-xs font-bold hover:bg-primary-container transition-all shadow-lg" href="{{ url('/kontak') }}">
                  <span>Konsultasi Deployment</span>
                  <span class="material-symbols-outlined text-base">north_east</span>
                </a>
              </div>
            </div>
          </div>
        </section>
        <!-- PRODUK 3: GREENSCHOOL -->
        <section class="bg-[#2E9E4F] text-on-primary py-space-2xl relative overflow-hidden">
          <div class="max-w-[1280px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
              <!-- Mockup iMac & iPhone Putih di Kiri -->
              <div class="lg:col-span-6 relative flex items-center justify-center">
                <div class="relative w-full max-w-lg">
                  <!-- Large iMac Monitor Frame -->
                  <div class="w-full bg-surface-container-lowest rounded-2xl p-3 shadow-2xl border-4 border-white/40">
                    <div class="h-6 bg-surface-container-low rounded-t-xl flex items-center px-3 gap-1.5 mb-2">
                      <div class="w-2.5 h-2.5 rounded-pill bg-surface-variant"></div>
                      <div class="w-2.5 h-2.5 rounded-pill bg-surface-variant"></div>
                      <div class="w-2.5 h-2.5 rounded-pill bg-surface-variant"></div>
                      <span class="font-label-sm text-label-sm text-on-surface-variant ml-2">Greenschool ERP Portal</span>
                    </div>
                    <div class="bg-surface p-4 rounded-lg flex flex-col gap-3">
                      <div class="flex justify-between items-center pb-2 border-b border-surface-variant">
                        <div class="font-headline-sm text-headline-sm text-primary font-bold">Portal Akademik Terpadu</div>
                        <span class="px-2 py-0.5 rounded-xs bg-green-100 text-green-800 font-label-sm text-label-sm font-semibold">Tahun Ajaran Aktif</span>
                      </div>
                      <div class="grid grid-cols-3 gap-2">
                        <div class="bg-surface-container-lowest p-2 rounded-xs border border-surface-variant">
                          <span class="font-label-sm text-label-sm text-on-surface-variant block">Jadwal Kelas</span>
                          <span class="font-label-md text-label-md font-bold text-primary">Tersinkronisasi</span>
                        </div>
                        <div class="bg-surface-container-lowest p-2 rounded-xs border border-surface-variant">
                          <span class="font-label-sm text-label-sm text-on-surface-variant block">Modul CBT</span>
                          <span class="font-label-md text-label-md font-bold text-primary">Siap Ujian</span>
                        </div>
                        <div class="bg-surface-container-lowest p-2 rounded-xs border border-surface-variant">
                          <span class="font-label-sm text-label-sm text-on-surface-variant block">Presensi</span>
                          <span class="font-label-md text-label-md font-bold text-primary">Real-time</span>
                        </div>
                      </div>
                      <div class="h-28 bg-surface-container-lowest rounded-xs border border-surface-variant p-2 flex flex-col justify-between">
                        <div class="font-label-md text-label-md font-semibold text-primary">Papan Pengumuman &amp; Forum Sekolah</div>
                        <div class="h-2 bg-surface-container-high rounded-xs w-3/4"></div>
                        <div class="h-2 bg-surface-container-high rounded-xs w-1/2"></div>
                      </div>
                    </div>
                  </div>
                  <!-- Base Stand -->
                  <div class="w-28 h-6 bg-white/40 mx-auto rounded-b-xs"></div>
                  <div class="w-48 h-2 bg-white/60 mx-auto rounded-pill"></div>
                  <!-- Overlapping White iPhone -->
                  <div class="absolute -bottom-6 -right-4 w-40 sm:w-48 bg-surface-container-lowest rounded-3xl p-2 shadow-2xl border-2 border-white hidden sm:block">
                    <div class="h-4 bg-surface-variant/40 rounded-pill w-12 mx-auto mb-2"></div>
                    <div class="bg-surface p-2 rounded-2xl flex flex-col gap-2">
                      <div class="font-label-sm text-label-sm font-bold text-primary">Greenschool Mobile</div>
                      <div class="h-10 bg-green-50 rounded-xs flex items-center justify-center font-label-sm text-label-sm text-green-700 font-bold">Kartu Siswa Digital</div>
                      <div class="h-12 bg-surface-container-lowest rounded-xs border border-surface-variant"></div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Info Column di Kanan -->
              <div class="lg:col-span-6 flex flex-col items-start">
                <span class="px-space-md py-space-xs rounded-xs bg-white/20 text-on-primary font-label-sm text-label-sm uppercase tracking-wider mb-space-sm font-bold"> EDUCATION ERP SYSTEM </span>
                <h2 class="font-headline-lg text-headline-lg font-bold text-white mb-space-xs">Greenschool</h2>
                <p class="font-body-lg text-body-lg text-white/90 mb-space-lg leading-relaxed">Aplikasi ERP untuk pendidikan sekolah, mengintegrasikan seluruh modul saling berhubungan.</p>
                <!-- Fitur Greenschool -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm w-full mb-space-xl">
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Manajemen Sekolah</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Manajemen Murid</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Forum Diskusi Kelas</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Ujian Online (CBT)</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Manajemen Guru</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Absensi Siswa &amp; Guru</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Perpustakaan Digital</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">E-Learning &amp; Upload Materi</span>
                  </div>
                </div>
                <a class="inline-flex items-center gap-space-xs px-space-xl py-space-sm bg-surface-container-lowest text-primary font-label-md text-label-md rounded-xs font-bold hover:bg-surface-container-low transition-all shadow-md" href="{{ url('/kontak') }}">
                  <span>Pelajari Greenschool</span>
                  <span class="material-symbols-outlined text-base">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>
        </section>
        <!-- PRODUK 4: KAMPUSKU -->
        <section class="bg-tertiary text-on-primary py-space-2xl border-t border-white/5 relative overflow-hidden">
          <div class="max-w-[1280px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
              <!-- Info di Kiri -->
              <div class="lg:col-span-6 flex flex-col items-start">
                <span class="px-space-md py-space-xs rounded-xs bg-surface-container-highest/20 text-secondary-container font-label-sm text-label-sm uppercase tracking-wider mb-space-sm font-bold"> HIGHER EDUCATION PLATFORM </span>
                <h2 class="font-headline-lg text-headline-lg font-bold text-on-primary mb-space-xs">Kampusku</h2>
                <p class="font-headline-sm text-headline-sm text-surface-container-high mb-space-md font-semibold">Sistem Informasi Akademik dan E-Learning Perguruan Tinggi Terpadu</p>
                <p class="font-body-md text-body-md text-surface-container-high mb-space-lg">Infrastruktur digital kampus skala besar yang mengintegrasikan Rencana Studi (KRS), penilaian berkas akreditasi, portal dosen pengampu, serta repositori riset dan perpustakaan digital secara komprehensif.</p>
                <!-- Modul Terstruktur -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md w-full mb-space-xl">
                  <div class="bg-white/5 p-3.5 rounded-lg flex items-start gap-3">
                    <span class="font-headline-sm text-headline-sm font-bold text-secondary-container">1.</span>
                    <div>
                      <div class="font-label-md text-label-md font-bold text-on-primary">E-Learning Dosen</div>
                      <div class="font-body-sm text-body-sm text-surface-container-high">Distribusi materi perkuliahan, penugasan, dan evaluasi hasil belajar.</div>
                    </div>
                  </div>
                  <div class="bg-white/5 p-3.5 rounded-lg flex items-start gap-3">
                    <span class="font-headline-sm text-headline-sm font-bold text-secondary-container">2.</span>
                    <div>
                      <div class="font-label-md text-label-md font-bold text-on-primary">E-Learning Mahasiswa</div>
                      <div class="font-body-sm text-body-sm text-surface-container-high">Akses materi interaktif, ruang pengumpulan tugas, dan forum diskusi.</div>
                    </div>
                  </div>
                  <div class="bg-white/5 p-3.5 rounded-lg flex items-start gap-3">
                    <span class="font-headline-sm text-headline-sm font-bold text-secondary-container">3.</span>
                    <div>
                      <div class="font-label-md text-label-md font-bold text-on-primary">Perpustakaan</div>
                      <div class="font-body-sm text-body-sm text-surface-container-high">Sirkulasi buku fisik, katalog digital, dan integrasi repositori jurnal ilmiah.</div>
                    </div>
                  </div>
                  <div class="bg-white/5 p-3.5 rounded-lg flex items-start gap-3">
                    <span class="material-symbols-outlined text-secondary-container text-2xl">domain</span>
                    <div>
                      <div class="font-label-md text-label-md font-bold text-on-primary">Portal Dosen &amp; Mahasiswa</div>
                      <div class="font-body-sm text-body-sm text-surface-container-high">Akses mandiri untuk KRS, KHS, transkrip, bimbingan, dan administrasi kampus.</div>
                    </div>
                  </div>
                </div>
                <a class="inline-flex items-center gap-space-xs px-space-xl py-space-sm bg-secondary-container text-primary font-label-md text-label-md rounded-xs font-bold hover:bg-secondary-fixed-dim transition-all shadow-[0px_3px_0px_#C9A100]" href="{{ url('/kontak') }}">
                  <span>Permintaan Presentasi</span>
                  <span class="material-symbols-outlined text-base">arrow_forward</span>
                </a>
              </div>
              <!-- Mockup MacBook Besar Miring di Kanan -->
              <div class="lg:col-span-6 flex justify-center">
                <div class="w-full max-w-xl bg-surface-container-highest/10 rounded-2xl p-3 shadow-2xl border border-white/10 transform lg:-rotate-2 hover:rotate-0 transition-transform duration-500">
                  <!-- Laptop Top Bar -->
                  <div class="h-6 bg-tertiary-container rounded-t-xl flex items-center justify-between px-3 mb-2">
                    <div class="flex gap-1.5">
                      <span class="w-2.5 h-2.5 rounded-pill bg-red-400"></span>
                      <span class="w-2.5 h-2.5 rounded-pill bg-yellow-400"></span>
                      <span class="w-2.5 h-2.5 rounded-pill bg-green-400"></span>
                    </div>
                    <span class="font-label-sm text-label-sm text-surface-container-high/60">SIAKAD &amp; E-Learning Kampusku</span>
                    <div class="w-4"></div>
                  </div>
                  <!-- Laptop Display Area -->
                  <div class="bg-surface-container-lowest text-primary rounded-xs p-4 flex flex-col gap-3 min-h-[360px]">
                    <div class="flex justify-between items-center border-b border-surface-variant pb-2">
                      <div class="font-headline-sm text-headline-sm font-bold text-primary">Sistem Informasi Akademik Terpadu</div>
                      <span class="px-2.5 py-0.5 rounded-xs bg-blue-100 text-blue-900 font-label-sm text-label-sm font-bold">Portal Utama Administrator</span>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                      <div class="bg-surface p-2 rounded-xs border border-surface-variant">
                        <span class="font-label-sm text-label-sm text-on-surface-variant block">Program Studi</span>
                        <span class="font-label-md text-label-md font-bold text-primary">Terakreditasi</span>
                      </div>
                      <div class="bg-surface p-2 rounded-xs border border-surface-variant">
                        <span class="font-label-sm text-label-sm text-on-surface-variant block">Status KRS</span>
                        <span class="font-label-md text-label-md font-bold text-primary">Periode Aktif</span>
                      </div>
                      <div class="bg-surface p-2 rounded-xs border border-surface-variant">
                        <span class="font-label-sm text-label-sm text-on-surface-variant block">Dosen Pengampu</span>
                        <span class="font-label-md text-label-md font-bold text-primary">Terverifikasi</span>
                      </div>
                      <div class="bg-surface p-2 rounded-xs border border-surface-variant">
                        <span class="font-label-sm text-label-sm text-on-surface-variant block">Sync PDDIKTI</span>
                        <span class="font-label-md text-label-md font-bold text-green-700">Terkoneksi</span>
                      </div>
                    </div>
                    <div class="flex-1 bg-surface rounded-xs border border-surface-variant p-3 flex flex-col justify-between">
                      <div class="flex justify-between items-center">
                        <span class="font-label-md text-label-md font-bold text-primary">Modul E-Learning &amp; Jadwal Kuliah Dosen</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Ruang Kelas Virtual</span>
                      </div>
                      <div class="space-y-2">
                        <div class="h-3 bg-surface-container-high rounded-xs w-full"></div>
                        <div class="h-3 bg-surface-container-high rounded-xs w-5/6"></div>
                        <div class="h-3 bg-surface-container-high rounded-xs w-4/6"></div>
                      </div>
                      <div class="flex justify-end gap-2">
                        <span class="px-3 py-1 bg-surface-container-high rounded-xs font-label-sm text-label-sm text-primary font-semibold">Cetak KHS</span>
                        <span class="px-3 py-1 bg-primary text-white rounded-xs font-label-sm text-label-sm font-semibold">Validasi Nilai</span>
                      </div>
                    </div>
                  </div>
                  <!-- Laptop Bottom Edge -->
                  <div class="w-full h-3 bg-surface-container-high rounded-b-lg mt-1 flex justify-center">
                    <div class="w-20 h-1 bg-surface-container-highest rounded-pill"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- PRODUK 5: KOTAKU (MOBILE APP SMARTCITY) -->
        <section class="bg-secondary-container text-primary py-space-2xl relative overflow-hidden">
          <div class="max-w-[1280px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
              <!-- Mockup TIGA IPHONE BIRU di Kiri -->
              <div class="lg:col-span-6 flex justify-center items-center gap-2 sm:gap-4 order-2 lg:order-1">
                <!-- Phone 1 (Left) -->
                <div class="w-28 sm:w-36 bg-[#1B2150] rounded-2xl p-1.5 shadow-xl border-2 border-white/50 transform -rotate-6">
                  <div class="bg-[#29A8E0] text-white rounded-xl p-2 h-64 sm:h-72 flex flex-col justify-between">
                    <div>
                      <div class="w-8 h-2 bg-white/40 rounded-pill mx-auto mb-2"></div>
                      <span class="font-label-sm text-label-sm font-bold block text-center">Peta Kota GIS</span>
                      <div class="mt-2 bg-white/20 rounded-xs h-28 flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl">map</span>
                      </div>
                    </div>
                    <div class="font-label-sm text-label-sm text-center bg-white/30 rounded-xs py-1">Infrastruktur</div>
                  </div>
                </div>
                <!-- Phone 2 (Center - Prominent) -->
                <div class="w-36 sm:w-48 bg-[#1B2150] rounded-3xl p-2 shadow-2xl border-2 border-white z-10">
                  <div class="bg-surface-container-lowest text-primary rounded-2xl p-3 h-80 sm:h-96 flex flex-col justify-between">
                    <div>
                      <div class="w-12 h-2.5 bg-surface-container-high rounded-pill mx-auto mb-3"></div>
                      <div class="flex items-center justify-between mb-3">
                        <span class="font-label-md text-label-md font-bold text-primary">Kotaku Smart</span>
                        <span class="material-symbols-outlined text-[#29A8E0]">notifications</span>
                      </div>
                      <!-- Generic UI Service Grid -->
                      <div class="grid grid-cols-2 gap-2 mb-3">
                        <div class="bg-blue-50 p-2 rounded-xs text-center">
                          <span class="material-symbols-outlined text-blue-600 block text-xl">report</span>
                          <span class="font-label-sm text-label-sm font-bold text-primary">E-Lapor</span>
                        </div>
                        <div class="bg-green-50 p-2 rounded-xs text-center">
                          <span class="material-symbols-outlined text-green-600 block text-xl">verified</span>
                          <span class="font-label-sm text-label-sm font-bold text-primary">Perizinan</span>
                        </div>
                      </div>
                      <div class="bg-surface p-2 rounded-xs">
                        <span class="font-label-sm text-label-sm font-bold text-on-surface-variant block">Status Pengaduan</span>
                        <div class="h-2 bg-[#29A8E0] rounded-xs mt-1"></div>
                      </div>
                    </div>
                    <button class="w-full py-2 bg-[#1B2150] text-white rounded-lg font-label-sm text-label-sm font-bold uppercase">Ajukan Laporan</button>
                  </div>
                </div>
                <!-- Phone 3 (Right) -->
                <div class="w-28 sm:w-36 bg-[#1B2150] rounded-2xl p-1.5 shadow-xl border-2 border-white/50 transform rotate-6">
                  <div class="bg-[#29A8E0] text-white rounded-xl p-2 h-64 sm:h-72 flex flex-col justify-between">
                    <div>
                      <div class="w-8 h-2 bg-white/40 rounded-pill mx-auto mb-2"></div>
                      <span class="font-label-sm text-label-sm font-bold block text-center">Dinas Perizinan</span>
                      <div class="mt-2 bg-white/20 rounded-xs h-28 flex items-center justify-center">
                        <span class="material-symbols-outlined text-3xl">assignment_turned_in</span>
                      </div>
                    </div>
                    <div class="font-label-sm text-label-sm text-center bg-white/30 rounded-xs py-1">Layanan Terpadu</div>
                  </div>
                </div>
              </div>
              <!-- Info di Kanan -->
              <div class="lg:col-span-6 flex flex-col items-start order-1 lg:order-2">
                <span class="px-space-md py-space-xs rounded-xs bg-[#1B2150] text-secondary-container font-label-sm text-label-sm uppercase tracking-wider mb-space-sm font-bold"> SMART GOVERNANCE PLATFORM </span>
                <h2 class="font-headline-lg text-headline-lg font-bold text-primary mb-space-xs">Kotaku</h2>
                <p class="font-body-lg text-body-lg text-primary/90 mb-space-lg leading-relaxed font-medium">Platform smart city mobile terintegrasi untuk layanan warga, pelaporan infrastruktur kota, dan pemantauan tata ruang daerah.</p>
                <div class="flex flex-col gap-space-sm w-full mb-space-xl">
                  <div class="flex items-center gap-space-xs bg-white/40 p-2.5 rounded-lg">
                    <span class="material-symbols-outlined text-primary text-xl">location_on</span>
                    <span class="font-body-md text-body-md text-primary font-bold">Peta GIS &amp; Pemetaan Infrastruktur</span>
                  </div>
                  <div class="flex items-center gap-space-xs bg-white/40 p-2.5 rounded-lg">
                    <span class="material-symbols-outlined text-primary text-xl">corporate_fare</span>
                    <span class="font-body-md text-body-md text-primary font-bold">Integrasi Perizinan Dinas Terkait</span>
                  </div>
                  <div class="flex items-center gap-space-xs bg-white/40 p-2.5 rounded-lg">
                    <span class="material-symbols-outlined text-primary text-xl">campaign</span>
                    <span class="font-body-md text-body-md text-primary font-bold">Portal Pengaduan Warga (E-Lapor)</span>
                  </div>
                  <div class="flex items-center gap-space-xs bg-white/40 p-2.5 rounded-lg">
                    <span class="material-symbols-outlined text-primary text-xl">speed</span>
                    <span class="font-body-md text-body-md text-primary font-bold">Monitoring Real-time Aset Perkotaan</span>
                  </div>
                </div>
                <a class="inline-flex items-center gap-space-xs px-space-xl py-space-sm bg-[#1B2150] text-white font-label-md text-label-md rounded-xs font-bold hover:bg-primary transition-all shadow-md" href="{{ url('/kontak') }}">
                  <span>Pelajari Solusi Smart City</span>
                  <span class="material-symbols-outlined text-base">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>
        </section>
        <!-- PRODUK 6: DESAKU APPS (SMARTDESA 4.0) -->
        <section class="bg-[#1A8C78] text-on-primary py-space-2xl relative overflow-hidden">
          <div class="max-w-[1280px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
              <!-- Info di Kiri -->
              <div class="lg:col-span-6 flex flex-col items-start">
                <span class="px-space-md py-space-xs rounded-xs bg-white/20 text-white font-label-sm text-label-sm uppercase tracking-wider mb-space-sm font-bold"> SMARTDESA 4.0 </span>
                <h2 class="font-headline-lg text-headline-lg font-bold text-white mb-space-xs">Desaku Apps</h2>
                <p class="font-body-lg text-body-lg text-white/90 mb-space-lg leading-relaxed">Aplikasi administrasi dan pelayanan mandiri warga desa.</p>
                <!-- Fitur Bercentang -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm w-full mb-space-xl">
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Permohonan Surat Mandiri</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">E-Lapor &amp; Aspirasi Warga</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Inventaris Aset Desa</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Transparansi Anggaran &amp; APBDes</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Profil &amp; Informasi Desa</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Statistik &amp; Data Penduduk</span>
                  </div>
                  <div class="flex items-center gap-space-xs sm:col-span-2">
                    <span class="material-symbols-outlined text-white text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-white font-medium">Wisata Desa &amp; UMKM BUMDes</span>
                  </div>
                </div>
                <a class="inline-flex items-center gap-space-xs px-space-xl py-space-sm bg-surface-container-lowest text-[#1A8C78] font-label-md text-label-md rounded-xs font-bold hover:bg-surface-container-low transition-all shadow-md" href="{{ url('/kontak') }}">
                  <span>Implementasi Desa Digital</span>
                  <span class="material-symbols-outlined text-base">arrow_forward</span>
                </a>
              </div>
              <!-- Mockup HP PUTIH BESAR di Kanan -->
              <div class="lg:col-span-6 flex justify-center">
                <div class="w-80 sm:w-96 bg-surface-container-lowest rounded-[44px] p-3 shadow-2xl border-4 border-white/50 transform rotate-2 hover:rotate-0 transition-transform duration-500">
                  <div class="w-28 h-4 bg-surface-container-highest rounded-pill mx-auto mb-3"></div>
                  <div class="bg-surface rounded-[34px] p-5 flex flex-col justify-between min-h-[560px] text-primary">
                    <div>
                      <div class="flex justify-between items-center mb-5 pb-3 border-b border-surface-variant">
                        <div>
                          <span class="font-label-sm text-label-sm text-on-surface-variant block uppercase">Pelayanan Desa Digital</span>
                          <span class="font-headline-sm text-headline-sm font-bold text-primary">Desaku Online</span>
                        </div>
                        <span class="material-symbols-outlined text-[#1A8C78] text-2xl">cottage</span>
                      </div>
                      <div class="bg-[#1A8C78]/10 p-3 rounded-xl mb-4">
                        <span class="font-label-sm text-label-sm text-[#1A8C78] font-bold block uppercase">Permohonan Surat Mandiri</span>
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Pilih jenis pengantar surat administrasi kependudukan Anda.</span>
                      </div>
                      <!-- Letter options list -->
                      <div class="space-y-2 mb-4">
                        <div class="p-3 bg-surface-container-lowest rounded-lg border border-surface-variant flex items-center justify-between">
                          <span class="font-label-md text-label-md font-semibold">Surat Keterangan Usaha</span>
                          <span class="material-symbols-outlined text-sm text-on-surface-variant">chevron_right</span>
                        </div>
                        <div class="p-3 bg-surface-container-lowest rounded-lg border border-surface-variant flex items-center justify-between">
                          <span class="font-label-md text-label-md font-semibold">Surat Keterangan Domisili</span>
                          <span class="material-symbols-outlined text-sm text-on-surface-variant">chevron_right</span>
                        </div>
                        <div class="p-3 bg-surface-container-lowest rounded-lg border border-surface-variant flex items-center justify-between">
                          <span class="font-label-md text-label-md font-semibold">Surat Pengantar SKCK</span>
                          <span class="material-symbols-outlined text-sm text-on-surface-variant">chevron_right</span>
                        </div>
                      </div>
                    </div>
                    <div class="pt-3 border-t border-surface-variant">
                      <button class="w-full py-3 bg-[#1A8C78] hover:bg-[#167867] text-white rounded-xl font-label-md text-label-md font-bold uppercase">Kirim Permohonan Baru</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- PRODUK 7: HRDKU -->
        <section class="bg-primary-container text-on-primary py-space-2xl relative overflow-hidden" style="background-image: repeating-linear-gradient(45deg, rgba(255,255,255,0.015) 0, rgba(255,255,255,0.015) 1px, transparent 0, transparent 24px);">
          <div class="max-w-[1280px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
              <!-- Info di Kiri -->
              <div class="lg:col-span-6 flex flex-col items-start">
                <span class="px-space-md py-space-xs rounded-xs bg-white/10 text-secondary-container font-label-sm text-label-sm uppercase tracking-wider mb-space-sm font-bold"> HUMAN RESOURCE MANAGEMENT </span>
                <h2 class="font-headline-lg text-headline-lg font-bold text-white mb-space-xs">HRDku</h2>
                <p class="font-body-lg text-body-lg text-surface-container-high mb-space-xl leading-relaxed">Sistem manajemen personalia, KPI karyawan, dan penggajian fleksibel.</p>
                <!-- 4 Langkah Bernomor Asli Brosur -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md w-full mb-space-xl">
                  <div class="bg-white/5 p-4 rounded-lg border-l-4 border-secondary-container">
                    <span class="font-headline-md text-headline-md font-bold text-secondary-container block">01</span>
                    <span class="font-label-md text-label-md font-bold text-white uppercase block mb-1">Master Data</span>
                    <span class="font-body-sm text-body-sm text-surface-container-high">Sentralisasi biodata karyawan, struktur jabatan, jenjang karir, dan hak tunjangan.</span>
                  </div>
                  <div class="bg-white/5 p-4 rounded-lg border-l-4 border-secondary-container">
                    <span class="font-headline-md text-headline-md font-bold text-secondary-container block">02</span>
                    <span class="font-label-md text-label-md font-bold text-white uppercase block mb-1">Input Data</span>
                    <span class="font-body-sm text-body-sm text-surface-container-high">Pencatatan jam kerja, lembur, absensi presisi, serta pengajuan cuti otomatis.</span>
                  </div>
                  <div class="bg-white/5 p-4 rounded-lg border-l-4 border-secondary-container">
                    <span class="font-headline-md text-headline-md font-bold text-secondary-container block">03</span>
                    <span class="font-label-md text-label-md font-bold text-white uppercase block mb-1">Proses Data</span>
                    <span class="font-body-sm text-body-sm text-surface-container-high">Kalkulasi gaji netto, pemotongan PPh 21 terintegrasi, dan iuran BPJS otomatis.</span>
                  </div>
                  <div class="bg-white/5 p-4 rounded-lg border-l-4 border-secondary-container">
                    <span class="font-headline-md text-headline-md font-bold text-secondary-container block">04</span>
                    <span class="font-label-md text-label-md font-bold text-white uppercase block mb-1">Laporan</span>
                    <span class="font-body-sm text-body-sm text-surface-container-high">Distribusi slip gaji digital terenkripsi, rekapitulasi KPI, dan laporan manajerial.</span>
                  </div>
                </div>
                <a class="inline-flex items-center gap-space-xs px-space-xl py-space-sm bg-secondary-container text-primary font-label-md text-label-md rounded-xs font-bold hover:bg-secondary-fixed-dim transition-all shadow-[0px_3px_0px_#C9A100]" href="{{ url('/kontak') }}">
                  <span>Demo Sistem HRDku</span>
                  <span class="material-symbols-outlined text-base">arrow_forward</span>
                </a>
              </div>
              <!-- Mockup Laptop Besar di Kanan -->
              <div class="lg:col-span-6 flex justify-center">
                <div class="w-full max-w-xl bg-surface-container-lowest/10 rounded-2xl p-3 shadow-2xl border border-white/20 transform lg:rotate-1 hover:rotate-0 transition-transform duration-500">
                  <div class="h-6 bg-tertiary rounded-t-lg flex items-center justify-between px-3 mb-2">
                    <div class="flex gap-1.5">
                      <span class="w-2.5 h-2.5 rounded-pill bg-red-400"></span>
                      <span class="w-2.5 h-2.5 rounded-pill bg-yellow-400"></span>
                      <span class="w-2.5 h-2.5 rounded-pill bg-green-400"></span>
                    </div>
                    <span class="font-label-sm text-label-sm text-surface-container-high">HRDku - Payroll &amp; Personnel Suite</span>
                    <div class="w-4"></div>
                  </div>
                  <!-- Dashboard Inner UI -->
                  <div class="bg-surface-container-lowest text-primary rounded-xs p-4 flex flex-col gap-3 min-h-[350px]">
                    <div class="flex justify-between items-center pb-2 border-b border-surface-variant">
                      <span class="font-label-md text-label-md font-bold">Rekapitulasi Penggajian &amp; Personalia</span>
                      <span class="font-label-sm text-label-sm text-green-700 bg-green-50 px-2 py-0.5 rounded-xs font-bold">Periode Berjalan</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                      <div class="p-2.5 bg-surface rounded-xs border border-surface-variant">
                        <span class="font-label-sm text-label-sm text-on-surface-variant block">Status Payroll</span>
                        <span class="font-label-md text-label-md font-bold text-primary">Tervalidasi Direksi</span>
                      </div>
                      <div class="p-2.5 bg-surface rounded-xs border border-surface-variant">
                        <span class="font-label-sm text-label-sm text-on-surface-variant block">Kepatuhan Pajak</span>
                        <span class="font-label-md text-label-md font-bold text-primary">PPh 21 Sesuai</span>
                      </div>
                      <div class="p-2.5 bg-surface rounded-xs border border-surface-variant">
                        <span class="font-label-sm text-label-sm text-on-surface-variant block">BPJS Ketenagakerjaan</span>
                        <span class="font-label-md text-label-md font-bold text-primary">Otomatis Terbit</span>
                      </div>
                    </div>
                    <div class="flex-1 bg-surface rounded-xs p-3 border border-surface-variant flex flex-col justify-between">
                      <div class="space-y-2">
                        <div class="flex justify-between font-body-sm text-body-sm text-on-surface-variant">
                          <span>Pemrosesan Slip Gaji Karyawan</span>
                          <span class="text-primary font-bold">Lengkap 100%</span>
                        </div>
                        <div class="w-full bg-surface-container-high h-2 rounded-xs">
                          <div class="bg-secondary h-2 rounded-xs w-full"></div>
                        </div>
                      </div>
                      <div class="space-y-1.5">
                        <div class="h-2.5 bg-surface-container-high rounded-xs w-4/5"></div>
                        <div class="h-2.5 bg-surface-container-high rounded-xs w-3/5"></div>
                      </div>
                    </div>
                  </div>
                  <!-- Laptop Hinge -->
                  <div class="w-full h-3 bg-surface-container-highest rounded-b-lg mt-1 flex justify-center">
                    <div class="w-24 h-1 bg-surface-container-high rounded-pill"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- PRODUK 8: DOKTERKU -->
        <section class="bg-surface-container-lowest text-primary py-space-2xl relative overflow-hidden">
          <div class="max-w-[1280px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
              <!-- Mockup TIGA HP PUTIH BESAR di Kiri -->
              <div class="lg:col-span-6 flex justify-center items-center gap-2 sm:gap-4 order-2 lg:order-1">
                <!-- HP 1: Konsultasi -->
                <div class="w-28 sm:w-36 bg-surface-container-lowest rounded-2xl p-1.5 shadow-xl border-2 border-surface-container-high transform -rotate-6">
                  <div class="bg-blue-50 text-primary rounded-xl p-2 h-64 sm:h-72 flex flex-col justify-between">
                    <div>
                      <div class="w-8 h-1.5 bg-surface-variant rounded-pill mx-auto mb-2"></div>
                      <span class="font-label-sm text-label-sm font-bold block text-center">Telekonsultasi</span>
                      <div class="mt-2 bg-white rounded-xs p-2 text-center shadow-xs">
                        <span class="material-symbols-outlined text-blue-600 block text-2xl">video_camera_front</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant block mt-1">Video Dokter</span>
                      </div>
                    </div>
                    <div class="bg-blue-600 text-white text-center font-label-sm text-label-sm rounded-xs py-1">Terkoneksi</div>
                  </div>
                </div>
                <!-- HP 2: Jadwal Janji Temu (Center) -->
                <div class="w-36 sm:w-48 bg-surface-container-lowest rounded-3xl p-2 shadow-2xl border-2 border-primary/20 z-10">
                  <div class="bg-surface rounded-2xl p-3 h-80 sm:h-96 flex flex-col justify-between">
                    <div>
                      <div class="w-10 h-2 bg-surface-container-high rounded-pill mx-auto mb-3"></div>
                      <div class="flex justify-between items-center mb-3">
                        <span class="font-label-md text-label-md font-bold text-primary">Dokterku</span>
                        <span class="material-symbols-outlined text-primary">calendar_month</span>
                      </div>
                      <div class="bg-white p-2.5 rounded-lg border border-surface-variant mb-2">
                        <span class="font-label-sm text-label-sm text-on-surface-variant block">Jadwal Temu Poliklinik</span>
                        <span class="font-label-md text-label-md font-bold text-primary">Spesialis Penyakit Dalam</span>
                      </div>
                      <div class="bg-white p-2.5 rounded-lg border border-surface-variant">
                        <span class="font-label-sm text-label-sm text-on-surface-variant block">Nomor Antrean Klinik</span>
                        <span class="font-headline-sm text-headline-sm font-bold text-blue-600">A-14</span>
                      </div>
                    </div>
                    <button class="w-full py-2 bg-primary text-white rounded-lg font-label-sm text-label-sm font-bold">Konfirmasi Jadwal</button>
                  </div>
                </div>
                <!-- HP 3: Rekam Medis -->
                <div class="w-28 sm:w-36 bg-surface-container-lowest rounded-2xl p-1.5 shadow-xl border-2 border-surface-container-high transform rotate-6">
                  <div class="bg-blue-50 text-primary rounded-xl p-2 h-64 sm:h-72 flex flex-col justify-between">
                    <div>
                      <div class="w-8 h-1.5 bg-surface-variant rounded-pill mx-auto mb-2"></div>
                      <span class="font-label-sm text-label-sm font-bold block text-center">Rekam Medis</span>
                      <div class="mt-2 bg-white rounded-xs p-2 text-center shadow-xs">
                        <span class="material-symbols-outlined text-emerald-600 block text-2xl">clinical_notes</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant block mt-1">Data Pasien</span>
                      </div>
                    </div>
                    <div class="bg-emerald-600 text-white text-center font-label-sm text-label-sm rounded-xs py-1">Tersimpan Aman</div>
                  </div>
                </div>
              </div>
              <!-- Info di Kanan -->
              <div class="lg:col-span-6 flex flex-col items-start order-1 lg:order-2">
                <span class="px-space-md py-space-xs rounded-xs bg-surface-container text-primary font-label-sm text-label-sm uppercase tracking-wider mb-space-sm font-bold"> DIGITAL HEALTHCARE PLATFORM </span>
                <h2 class="font-headline-lg text-headline-lg font-bold text-primary mb-space-xs">Dokterku</h2>
                <p class="font-body-lg text-body-lg text-on-surface-variant mb-space-lg leading-relaxed">Platform layanan kesehatan digital untuk telekonsultasi dokter dan penjadwalan antrean poliklinik.</p>
                <!-- 8 Fitur Bercentang Dokterku -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm w-full mb-space-xl">
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-primary font-medium">Mencari Dokter Spesialis</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-primary font-medium">Konsultasi Online &amp; Video Call</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-primary font-medium">Daily Health Report &amp; Vital Sign</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-primary font-medium">Profil Lengkap &amp; STR Dokter</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-primary font-medium">Buat Appointment Jadwal Klinik</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-primary font-medium">Integrasi Smart Watch Pasien</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-primary font-medium">Follow Up &amp; Jadwal Kontrol</span>
                  </div>
                  <div class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-green-600 text-lg">check_circle</span>
                    <span class="font-body-md text-body-md text-primary font-medium">Rekam Medis Elektronik</span>
                  </div>
                </div>
                <a class="inline-flex items-center gap-space-xs px-space-xl py-space-sm bg-primary text-white font-label-md text-label-md rounded-xs font-bold hover:bg-primary-container transition-all shadow-md" href="{{ url('/kontak') }}">
                  <span>Pelajari Dokterku Ecosystem</span>
                  <span class="material-symbols-outlined text-base">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>
        </section>
        <!-- PRODUK 9: TRAVEL CITY APP -->
        <section class="bg-[#EBF3FC] text-primary py-space-2xl relative overflow-hidden">
          <div class="max-w-[1280px] mx-auto px-margin">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
              <!-- Info di Kiri -->
              <div class="lg:col-span-6 flex flex-col items-start">
                <span class="px-space-md py-space-xs rounded-xs bg-white text-primary font-label-sm text-label-sm uppercase tracking-wider mb-space-sm font-bold shadow-xs"> TOURISM &amp; REGIONAL CULTURE </span>
                <h2 class="font-headline-lg text-headline-lg font-bold text-primary mb-space-xs">Travel City App</h2>
                <p class="font-body-lg text-body-lg text-on-surface-variant mb-space-xl leading-relaxed">Aplikasi eksplorasi potensi daerah yang memudahkan wisatawan menemukan kuliner khas, destinasi wisata unggulan, kalender agenda/event kebudayaan, serta pemesanan tiket online langsung.</p>
                <div class="grid grid-cols-2 gap-space-md w-full mb-space-xl">
                  <div class="bg-white p-3.5 rounded-lg shadow-xs">
                    <span class="material-symbols-outlined text-[#29A8E0] mb-1">restaurant</span>
                    <div class="font-label-md text-label-md font-bold text-primary">Kuliner Khas Daerah</div>
                    <div class="font-body-sm text-body-sm text-on-surface-variant">Direktori sentra kuliner autentik lokal.</div>
                  </div>
                  <div class="bg-white p-3.5 rounded-lg shadow-xs">
                    <span class="material-symbols-outlined text-[#29A8E0] mb-1">explore</span>
                    <div class="font-label-md text-label-md font-bold text-primary">Destinasi Wisata Unggulan</div>
                    <div class="font-body-sm text-body-sm text-on-surface-variant">Navigasi rute dan fasilitas spot rekreasi.</div>
                  </div>
                  <div class="bg-white p-3.5 rounded-lg shadow-xs">
                    <span class="material-symbols-outlined text-[#29A8E0] mb-1">event</span>
                    <div class="font-label-md text-label-md font-bold text-primary">Agenda Budaya &amp; Event</div>
                    <div class="font-body-sm text-body-sm text-on-surface-variant">Kalender pertunjukan festival tahunan.</div>
                  </div>
                  <div class="bg-white p-3.5 rounded-lg shadow-xs">
                    <span class="material-symbols-outlined text-[#29A8E0] mb-1">confirmation_number</span>
                    <div class="font-label-md text-label-md font-bold text-primary">E-Tiket Langsung</div>
                    <div class="font-body-sm text-body-sm text-on-surface-variant">Pemesanan tiket masuk tanpa antre di lokasi.</div>
                  </div>
                </div>
                <a class="inline-flex items-center gap-space-xs px-space-xl py-space-sm bg-primary text-white font-label-md text-label-md rounded-xs font-bold hover:bg-primary-container transition-all shadow-md" href="{{ url('/kontak') }}">
                  <span>Kembangkan Aplikasi Daerah</span>
                  <span class="material-symbols-outlined text-base">arrow_forward</span>
                </a>
              </div>
              <!-- Mockup HP Putih Besar di Kanan -->
              <div class="lg:col-span-6 flex justify-center">
                <div class="w-80 sm:w-96 bg-white rounded-[44px] p-3 shadow-2xl border-4 border-white transform lg:rotate-2 hover:rotate-0 transition-transform duration-500">
                  <div class="w-24 h-4 bg-surface-container-high rounded-pill mx-auto mb-3"></div>
                  <div class="bg-surface rounded-[34px] p-5 flex flex-col justify-between min-h-[560px]">
                    <div>
                      <div class="flex justify-between items-center mb-4">
                        <span class="font-headline-sm text-headline-sm font-bold text-primary">Jelajah Kota</span>
                        <span class="material-symbols-outlined text-primary">search</span>
                      </div>
                      <!-- Banner Image Placeholder -->
                      <div class="w-full h-36 bg-surface-container-high rounded-xl mb-4 relative overflow-hidden flex flex-col justify-end p-3">
                        <div class="absolute inset-0 bg-linear-to-t from-primary/80 to-transparent"></div>
                        <span class="relative font-label-md text-label-md text-white font-bold">Festival Seni &amp; Budaya Tahunan</span>
                        <span class="relative font-body-sm text-body-sm text-white/80">Pemesanan Tiket Online Terbuka</span>
                      </div>
                      <!-- Category Pills -->
                      <div class="flex gap-2 mb-4 overflow-x-auto pb-1">
                        <span class="px-3 py-1 bg-primary text-white rounded-pill font-label-sm text-label-sm font-semibold shrink-0">Semua Wisata</span>
                        <span class="px-3 py-1 bg-surface-container-lowest text-primary rounded-pill font-label-sm text-label-sm shrink-0">Kuliner</span>
                        <span class="px-3 py-1 bg-surface-container-lowest text-primary rounded-pill font-label-sm text-label-sm shrink-0">Sejarah</span>
                      </div>
                      <!-- Spot Card -->
                      <div class="bg-surface-container-lowest rounded-xl p-3 border border-surface-variant flex items-center gap-3">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-primary">
                          <span class="material-symbols-outlined">museum</span>
                        </div>
                        <div>
                          <span class="font-label-md text-label-md font-bold text-primary block">Kawasan Cagar Budaya</span>
                          <span class="font-body-sm text-body-sm text-on-surface-variant">Buka Setiap Hari • Tiket Elektronik</span>
                        </div>
                      </div>
                    </div>
                    <div class="pt-3 border-t border-surface-variant">
                      <button class="w-full py-3 bg-[#29A8E0] text-white rounded-xl font-label-md text-label-md font-bold uppercase tracking-wider">Beli Tiket Masuk</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- 3. SEKSI KLIEN KAMI (OUR CLIENTS) -->
        <section class="bg-[#EAF5EE] text-primary py-space-2xl relative">
          <div class="max-w-[1280px] mx-auto px-margin">
            <!-- Section Title & Subtext -->
            <div class="text-center max-w-3xl mx-auto mb-space-2xl">
              <span class="font-category-eyebrow text-category-eyebrow text-green-800 uppercase tracking-widest block mb-space-xs">Track Record &amp; Partnerships</span>
              <h2 class="font-display-xl text-display-xl font-extrabold uppercase text-primary tracking-tight">OUR CLIENTS</h2>
              <div class="w-16 h-1.5 bg-green-700 mx-auto mt-space-sm mb-space-md rounded-pill"></div>
              <p class="font-body-lg text-body-lg text-on-surface-variant">Berbagai institusi swasta, yayasan, dan pemerintah daerah yang telah mempercayakan arsitektur sistem informasi dan digitalisasi operasionalnya kepada kami.</p>
            </div>
            <!-- Grid 5 Kolom x 3 Baris (15 Kotak Putih Rounded Berborder Tipis) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-space-md">
              <!-- Klien 1: PT. Herfinta F & P -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">HF</div>
                <span class="font-label-md text-label-md font-bold text-primary">PT. Herfinta F &amp; P</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Agro &amp; Plantation</span>
              </div>
              <!-- Klien 2: Klinik Gigi Dentes -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">KD</div>
                <span class="font-label-md text-label-md font-bold text-primary">Klinik Gigi Dentes</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Healthcare Provider</span>
              </div>
              <!-- Klien 3: Pemkab Bantul -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">PB</div>
                <span class="font-label-md text-label-md font-bold text-primary">Pemkab Bantul</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Pemerintah Daerah</span>
              </div>
              <!-- Klien 4: PT. Dharmasraya Lestarindo -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">DL</div>
                <span class="font-label-md text-label-md font-bold text-primary">PT. Dharmasyara Lestarindo</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Enterprise Agriculture</span>
              </div>
              <!-- Klien 5: PT. Khatulistiwa Sinergi Omnidaya -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">KS</div>
                <span class="font-label-md text-label-md font-bold text-primary">PT. Khatulistiwa Sinergi Omnidaya</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Industrial Corporate</span>
              </div>
              <!-- Klien 6: Yayasan Bunda Siti Banun -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">SB</div>
                <span class="font-label-md text-label-md font-bold text-primary">Yayasan Bunda Siti Banun</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Education Foundation</span>
              </div>
              <!-- Klien 7: PT. Karya Hevea Indonesia -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">KH</div>
                <span class="font-label-md text-label-md font-bold text-primary">PT. Karya Hevea Indonesia</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Agro Industry</span>
              </div>
              <!-- Klien 8: PT. Samudra Sawit Nabati -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">SS</div>
                <span class="font-label-md text-label-md font-bold text-primary">PT. Samudra Sawit Nabati</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Palm Oil Refineries</span>
              </div>
              <!-- Klien 9: PT. Simpang Kanan Lestarindo -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">SK</div>
                <span class="font-label-md text-label-md font-bold text-primary">PT. Simpang Kanan Lestarindo</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Plantation Group</span>
              </div>
              <!-- Klien 10: PT. Raya Padang Langkat -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">RP</div>
                <span class="font-label-md text-label-md font-bold text-primary">PT. Raya Padang Langkat</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Enterprise Plantation</span>
              </div>
              <!-- Klien 11: PT. Hamparan Sentosa -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">HS</div>
                <span class="font-label-md text-label-md font-bold text-primary">PT. Hamparan Sentosa</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Commercial Agriculture</span>
              </div>
              <!-- Klien 12: PT. Mujur Lestari -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">ML</div>
                <span class="font-label-md text-label-md font-bold text-primary">PT. Mujur Lestari</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Resource Management</span>
              </div>
              <!-- Klien 13: PT. Gunung Selamat Lestarindo -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">GS</div>
                <span class="font-label-md text-label-md font-bold text-primary">PT. Gunung Selamat Lestarindo</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Agro Corporation</span>
              </div>
              <!-- Klien 14: Bengkulu Sawit Lestari -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">BS</div>
                <span class="font-label-md text-label-md font-bold text-primary">Bengkulu Sawit Lestari</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Mill &amp; Extraction</span>
              </div>
              <!-- Klien 15: Djalaluddin Pane Foundation -->
              <div class="bg-surface-container-lowest rounded-xl p-space-md border border-primary/10 flex flex-col items-center justify-center text-center shadow-xs hover:shadow-md transition-shadow min-h-[140px]">
                <div class="w-12 h-12 rounded-pill bg-surface-container-high/60 flex items-center justify-center text-on-surface-variant font-bold text-lg mb-2">DP</div>
                <span class="font-label-md text-label-md font-bold text-primary">Djalaluddin Pane Foundation</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">Philanthropy &amp; Education</span>
              </div>
            </div>
          </div>
        </section>
        <!-- BOTTOM CALL TO ACTION STRIP -->
        <section class="bg-tertiary-container text-on-primary py-space-xl">
          <div class="max-w-[1280px] mx-auto px-margin flex flex-col md:flex-row items-center justify-between gap-space-lg">
            <div class="flex flex-col">
              <span class="font-category-eyebrow text-category-eyebrow text-secondary-container uppercase">Solusi Kustom &amp; Integrasi API</span>
              <h3 class="font-headline-md text-headline-md font-bold text-white">Perlu arsitektur sistem khusus untuk skala bisnis Anda?</h3>
            </div>
            <div class="flex items-center gap-space-md">
              <a class="inline-flex items-center justify-center px-space-xl py-space-md bg-secondary-container hover:bg-secondary-fixed-dim text-primary font-label-md text-label-md font-bold uppercase rounded-lg shadow-[0px_3px_0px_#C9A100] transition-all transform hover:-translate-y-0.5" href="{{ url('/kontak') }}">Jadwalkan Konsultasi Teknis</a>
            </div>
          </div>
        </section>
      </div>
    </main>
@endsection
