<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>SIBUCARA PRO - Sistem Informasi Budidaya Cabai Rawit</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <meta name="description" content="SIBUCARA PRO - sistem informasi untuk mengelola budidaya cabai rawit: pertanian, pekerja, jadwal, panen, dan keuangan." />
    <style>
      body {
        font-family: "Plus Jakarta Sans", sans-serif;
      }
      [x-cloak] { display: none !important; }
      /* scroll halus + offset agar judul section tidak tertutup navbar fixed (h-20) */
      html { scroll-behavior: smooth; scroll-padding-top: 5rem; }
      @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
    </style>
  </head>
  <body class="bg-white text-slate-800">
    <!-- Navbar -->
    <nav
      x-data="{ open: false }"
      class="fixed w-full z-50 bg-white/90 backdrop-blur-md border-b border-slate-100"
    >
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
          <!-- Logo -->
          <a href="#beranda" class="flex items-center gap-2">
            <i class="fas fa-leaf text-[#288140] text-2xl" aria-hidden="true"></i>
            <span class="font-extrabold text-xl tracking-tight text-slate-800"
              >SIBUCARA<span class="text-[#288140]">PRO</span></span
            >
          </a>

          <!-- Desktop Menu -->
          <div class="hidden md:flex space-x-8">
            <a href="#beranda" class="text-[#288140] font-semibold">Beranda</a>
            <a
              href="#fitur"
              class="text-slate-500 hover:text-[#288140] font-medium transition"
              >Fitur</a
            >
            <a
              href="#informasi"
              class="text-slate-500 hover:text-[#288140] font-medium transition"
              >Informasi</a
            >
            <a
              href="#bantuan"
              class="text-slate-500 hover:text-[#288140] font-medium transition"
              >Bantuan</a
            >
          </div>

          <!-- Action Button -->
          <div class="hidden md:flex items-center space-x-4">
            @auth
              <a
                href="{{ route('dashboard') }}"
                class="bg-[#288140] hover:bg-[#206833] text-white px-5 py-2.5 rounded-full font-semibold transition shadow-md"
              >
                Buka Dashboard
              </a>
            @else
              <a
                href="{{ route('login') }}"
                class="text-slate-600 hover:text-[#288140] font-semibold transition"
                >Masuk</a
              >
              @if (Route::has('register'))
                <a
                  href="{{ route('register') }}"
                  class="bg-[#288140] hover:bg-[#206833] text-white px-5 py-2.5 rounded-full font-semibold transition shadow-md"
                >
                  Daftar
                </a>
              @endif
            @endauth
          </div>

          <button type="button" @click="open = !open"
            class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg text-slate-700 hover:bg-green-50"
            aria-label="Buka atau tutup menu navigasi" :aria-expanded="open.toString()">
            <i class="fas fa-bars" :class="open ? 'fa-times' : 'fa-bars'" aria-hidden="true"></i>
          </button>
        </div>

        <div x-show="open" x-cloak x-transition class="md:hidden border-t border-slate-100 py-4">
          <div class="flex flex-col gap-4 px-4">
            <a @click="open = false" href="#beranda" class="font-semibold text-[#288140]">Beranda</a>
            <a @click="open = false" href="#fitur" class="font-medium text-slate-600">Fitur</a>
            <a @click="open = false" href="#informasi" class="font-medium text-slate-600">Informasi</a>
            <a @click="open = false" href="#bantuan" class="font-medium text-slate-600">Bantuan</a>
            <div class="flex flex-col gap-3 border-t border-slate-100 pt-4">
              @auth
                <a href="{{ route('dashboard') }}" class="rounded-full bg-[#288140] px-5 py-2.5 text-center font-semibold text-white">Buka Dashboard</a>
              @else
                <a href="{{ route('login') }}" class="font-semibold text-slate-600">Masuk</a>
                @if (Route::has('register'))
                  <a href="{{ route('register') }}" class="rounded-full bg-[#288140] px-5 py-2.5 text-center font-semibold text-white">Daftar</a>
                @endif
              @endauth
            </div>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section
      id="beranda"
      class="relative pt-28 pb-20 sm:pb-28 lg:pt-36 lg:pb-40 bg-slate-900 overflow-hidden min-h-[560px] sm:min-h-[600px] flex items-center"
    >
      <!-- Background Image -->
      <img
        src="https://images.unsplash.com/photo-1592982537447-6f2334208f34?q=80&w=2000&auto=format&fit=crop"
        alt="" aria-hidden="true" fetchpriority="high"
        class="absolute inset-0 w-full h-full object-cover opacity-50"
      />
      <div
        class="absolute inset-0 bg-gradient-to-r from-slate-900/90 to-transparent"
      ></div>

      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="max-w-2xl text-white">
          <!-- Cuaca Lahan -->
          @php
            $cuacaTersedia = ($cuaca['status'] ?? 'error') === 'ok' && ! empty($cuaca['prakiraan']);
            $cuacaSekarang = $cuacaTersedia ? (array) collect($cuaca['prakiraan'])->first() : [];
          @endphp
          <div
            class="inline-flex flex-wrap items-center gap-4 bg-black/40 backdrop-blur-sm border border-white/10 rounded-xl p-3 mb-6"
          >
            @if ($cuacaTersedia)
              <div>
                <div class="text-[10px] uppercase tracking-wide text-slate-400">Prakiraan Cuaca</div>
                <div class="text-2xl font-bold">
                  {{ $cuacaSekarang['suhu'] !== null ? round((float) $cuacaSekarang['suhu']).'°C' : '-' }}
                </div>
                <div class="text-xs text-slate-300">
                  <i class="fas fa-location-dot me-1"></i>{{ $cuaca['lokasi'] ?? '' }}
                </div>
                @if (! empty($cuacaSekarang['kondisi']))
                  <div class="text-xs text-slate-400">{{ $cuacaSekarang['kondisi'] }}</div>
                @endif
              </div>
              <div class="flex gap-3 text-sm text-slate-300">
                @foreach ($cuacaHarian as $hari)
                  <div class="flex flex-col items-center gap-1">
                    <i class="fas {{ $hari['ikon'] }} text-yellow-200" aria-hidden="true"></i>
                    <span>{{ $hari['label'] }}</span>
                    @if ($hari['suhu'] !== null)
                      <span class="text-xs text-slate-400">{{ $hari['suhu'] }}°</span>
                    @endif
                  </div>
                @endforeach
              </div>
            @else
              <div class="text-sm text-slate-300">
                <i class="fas fa-cloud-sun me-2" aria-hidden="true"></i>{{ $cuaca['pesan'] ?? 'Prakiraan cuaca belum tersedia.' }}
              </div>
            @endif
          </div>

          <h1
            class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-6"
          >
            Kelola Budidaya Cabai Rawit <br class="hidden sm:block" />
            <span class="text-[#64d07b]">Lebih Cerdas & Terintegrasi</span>
          </h1>
          <p class="text-base sm:text-lg text-slate-300 mb-10 leading-relaxed">
            Kelola kegiatan budidaya cabai rawit secara lebih terstruktur.
            Pantau aktivitas lahan, atur pekerjaan, dan catat perkembangan
            budidaya melalui satu sistem informasi.
          </p>

          <!-- Statistik -->
          <div class="flex flex-wrap gap-6 sm:gap-8 border-t border-white/20 pt-6">
            <div>
              <div class="text-3xl font-bold text-[#64d07b]">{{ $statistik['jumlah_lahan'] }}</div>
              <div class="text-sm text-slate-300">Lahan Terdaftar</div>
            </div>
            <div>
              <div class="text-3xl font-bold text-[#64d07b]">{{ number_format($statistik['total_luas_hektar'], 2, ',', '.') }} ha</div>
              <div class="text-sm text-slate-300">Total Luas Lahan</div>
            </div>
            <div>
              <div class="text-3xl font-bold text-[#64d07b]">3</div>
              <div class="text-sm text-slate-300">Peran Pengguna</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Smart Dashboard Preview -->
    <section id="fitur" class="py-16 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-8 items-center">
          <!-- Left: Dashboard Mockup -->
          <div
            class="w-full lg:w-2/3 bg-slate-900 rounded-2xl p-8 flex items-center justify-center min-h-[260px] sm:min-h-[400px] shadow-2xl relative overflow-hidden"
          >
            <div
              class="absolute inset-0 opacity-10"
              style="
                background-image: radial-gradient(
                  circle at 2px 2px,
                  white 1px,
                  transparent 0
                );
                background-size: 20px 20px;
              "
            ></div>
            <div class="text-center z-10">
              <div
                class="w-16 h-16 rounded-full bg-[#288140]/20 flex items-center justify-center mx-auto mb-4 border border-[#288140]/30"
              >
                <i class="fas fa-chart-pie text-3xl text-[#64d07b]"></i>
              </div>
              <h3 class="text-xl font-bold text-white mb-2">Smart Dashboard</h3>
              <p class="text-slate-400">
                Pantau informasi dan aktivitas budidaya cabai rawit
              </p>
            </div>
          </div>

          <!-- Right: List -->
          <div
            class="w-full lg:w-1/3 bg-white p-6 rounded-2xl shadow-sm border border-slate-100"
          >
            <h4 class="font-bold text-lg mb-4">Yang Bisa Anda Kelola</h4>
            <div class="space-y-4">
              <div
                class="flex items-center gap-3 border-b border-slate-50 pb-3"
              >
                <div
                  class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600"
                >
                  <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                  <div class="font-semibold text-sm">Lahan & Pekerja</div>
                  <div class="text-xs text-slate-500">
                    Data lahan, lokasi, luas, dan pekerja terdaftar
                  </div>
                </div>
              </div>
              <div
                class="flex items-center gap-3 border-b border-slate-50 pb-3"
              >
                <div
                  class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600"
                >
                  <i class="fas fa-clipboard-list"></i>
                </div>
                <div>
                  <div class="font-semibold text-sm">Jadwal & Tugas</div>
                  <div class="text-xs text-slate-500">
                    Penyusunan jadwal dan pemantauan status pekerjaan
                  </div>
                </div>
              </div>
              <div class="flex items-center gap-3">
                <div
                  class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600"
                >
                  <i class="fas fa-cloud-sun"></i>
                </div>
                <div>
                  <div class="font-semibold text-sm">Cuaca Lahan</div>
                  <div class="text-xs text-slate-500">
                    Prakiraan cuaca berdasarkan lokasi lahan
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Lahan Terdaftar -->
    <section class="py-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
          class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between mb-8 border-b pb-4"
        >
          <div>
            <h2 class="text-2xl font-bold">Lahan Terdaftar</h2>
            <p class="mt-1 text-sm text-slate-500">
              Data lahan yang tercatat langsung di sistem SIBUCARA PRO.
            </p>
          </div>
          <p class="text-sm font-semibold text-[#288140]">
            {{ $statistik['jumlah_lahan'] }} lahan
          </p>
        </div>

        @if ($pertanians->isEmpty())
          <div
            class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center"
          >
            <i class="fas fa-seedling text-4xl text-slate-300" aria-hidden="true"></i>
            <h3 class="mt-4 font-bold text-lg text-slate-700">Belum ada lahan terdaftar</h3>
            <p class="mt-1 text-sm text-slate-500">
              Lahan yang ditambahkan oleh pemilik akan muncul di bagian ini.
            </p>
          </div>
        @else
          @php
            $gambarLahan = [
              'https://images.unsplash.com/photo-1599940824399-b87987ceb72a?w=500&auto=format&fit=crop',
              'https://images.unsplash.com/photo-1592982537447-6f2334208f34?w=500&auto=format&fit=crop',
              'https://images.unsplash.com/photo-1627920769841-f8c5b61e2286?w=500&auto=format&fit=crop',
              'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=500&auto=format&fit=crop',
            ];
          @endphp

          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($pertanians as $pertanian)
              <div
                class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-lg transition-shadow"
              >
                <img
                  src="{{ $gambarLahan[$loop->index % count($gambarLahan)] }}"
                  class="w-full h-40 object-cover"
                  alt="Ilustrasi lahan pertanian" loading="lazy"
                />
                <div class="p-5">
                  <div
                    class="text-xs font-bold text-white bg-green-600 px-2 py-1 rounded inline-block mb-2"
                  >
                    Terdaftar
                  </div>
                  <h3 class="font-bold text-lg mb-2">{{ $pertanian->nama_pertanian }}</h3>
                  <div class="space-y-2 text-sm text-slate-600 mb-4">
                    <div class="flex items-center gap-2">
                      <i class="fas fa-map-marker-alt w-4"></i>
                      {{ $pertanian->lokasi ?: 'Lokasi belum diisi' }}
                    </div>
                    <div class="flex items-center gap-2">
                      <i class="fas fa-expand w-4"></i> {{ $pertanian->luasLahanTerformat() }}
                    </div>
                    <div class="flex items-center gap-2">
                      <i class="fas fa-users w-4"></i>
                      @if ($pertanian->anggota_terdaftar_count > 0)
                        {{ $pertanian->anggota_terdaftar_count }} anggota bergabung
                      @else
                        Belum ada anggota bergabung
                      @endif
                    </div>
                  </div>
                  @if (filled($pertanian->deskripsi))
                    <p class="mb-4 text-sm text-slate-500">
                      {{ \Illuminate\Support\Str::limit($pertanian->deskripsi, 90) }}
                    </p>
                  @endif
                  <a
                    href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                    class="block w-full text-center bg-[#eaf4eb] text-[#288140] hover:bg-[#288140] hover:text-white font-semibold py-2 rounded-lg transition-colors border border-[#288140]"
                  >
                    Lihat Detail
                  </a>
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </section>

    <!-- Informasi Budidaya Cabai Rawit -->
    <section id="informasi" class="py-12 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold mb-8">Informasi & Panduan Budidaya</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <!-- Art 1 -->
          <div
            class="relative rounded-2xl overflow-hidden h-60 sm:h-72 group"
          >
            <img
              src="https://images.unsplash.com/photo-1592982537447-6f2334208f34?w=800&auto=format&fit=crop"
              alt=""
              aria-hidden="true"
              loading="lazy"
              class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            />
            <div
              class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"
            ></div>
            <div class="absolute bottom-0 left-0 p-6">
              <span
                class="bg-green-500 text-white text-xs font-bold px-2 py-1 rounded mb-2 inline-block"
                >Panduan</span
              >
              <h3 class="text-white font-bold text-xl leading-tight">
                Sukses Budidaya Cabai Rawit di Musim Kemarau
              </h3>
            </div>
          </div>
          <!-- Art 2 -->
          <div
            class="relative rounded-2xl overflow-hidden h-60 sm:h-72 group"
          >
            <img
              src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&auto=format&fit=crop"
              alt=""
              aria-hidden="true"
              loading="lazy"
              class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            />
            <div
              class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"
            ></div>
            <div class="absolute bottom-0 left-0 p-6">
              <span
                class="bg-orange-500 text-white text-xs font-bold px-2 py-1 rounded mb-2 inline-block"
                >Cuaca</span
              >
              <h3 class="text-white font-bold text-xl leading-tight">
                Antisipasi Cuaca Panas Menyengat di Indonesia
              </h3>
            </div>
          </div>
          <!-- Art 3 -->
          <div
            class="relative rounded-2xl overflow-hidden h-60 sm:h-72 group"
          >
            <img
              src="https://images.unsplash.com/photo-1627920769841-f8c5b61e2286?w=800&auto=format&fit=crop"
              alt=""
              aria-hidden="true"
              loading="lazy"
              class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            />
            <div
              class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent"
            ></div>
            <div class="absolute bottom-0 left-0 p-6">
              <span
                class="bg-green-500 text-white text-xs font-bold px-2 py-1 rounded mb-2 inline-block"
                >Panduan</span
              >
              <h3 class="text-white font-bold text-xl leading-tight">
                Teknik Pemupukan Optimal untuk Hasil Maksimal
              </h3>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- PRO Features -->
    <section class="py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
          class="bg-gradient-to-br from-[#eaf4eb] to-[#d1ebd4] rounded-3xl p-6 sm:p-8 lg:p-12 flex flex-col lg:flex-row items-center gap-8 lg:gap-12"
        >
          <!-- Left Banner -->
          <div class="w-full lg:w-1/2 flex justify-center">
            <div class="text-center">
              <div
                class="w-32 h-32 bg-white rounded-full flex items-center justify-center shadow-xl mx-auto mb-6"
              >
                <i class="fas fa-leaf text-5xl text-[#288140]"></i>
              </div>
              <h2 class="text-3xl sm:text-4xl font-extrabold text-[#288140] tracking-tight">
                SIBUCARA<span class="text-slate-800">PRO</span>
              </h2>
              <p
                class="text-sm font-semibold tracking-widest text-slate-500 mt-2 uppercase"
              >
                Sistem Budidaya Cabai Rawit
              </p>
            </div>
          </div>
          <!-- Right Content -->
          <div class="w-full lg:w-1/2">
            <h3 class="text-2xl sm:text-3xl font-bold mb-4 text-slate-800">
              Satu Platform,<br />Pengelolaan Budidaya Cabai Rawit
            </h3>
            <p class="text-slate-600 mb-8 leading-relaxed">
              Kelola pencatatan dan aktivitas budidaya cabai rawit dalam satu
              platform sesuai peran pengguna.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
              <div class="flex items-start gap-3">
                <i class="fas fa-check-circle text-[#288140] mt-1"></i>
                <span class="text-slate-700 font-medium"
                  >Manajemen Pekerja</span
                >
              </div>
              <div class="flex items-start gap-3">
                <i class="fas fa-check-circle text-[#288140] mt-1"></i>
                <span class="text-slate-700 font-medium">Pencatatan Biaya</span>
              </div>
              <div class="flex items-start gap-3">
                <i class="fas fa-check-circle text-[#288140] mt-1"></i>
                <span class="text-slate-700 font-medium"
                  >Pemantauan Kondisi Lahan</span
                >
              </div>
              <div class="flex items-start gap-3">
                <i class="fas fa-check-circle text-[#288140] mt-1"></i>
                <span class="text-slate-700 font-medium"
                  >Informasi Aktivitas</span
                >
              </div>
            </div>
            <a
              href="#bantuan"
              class="inline-flex items-center gap-2 bg-[#288140] hover:bg-[#206833] text-white px-6 py-3 rounded-xl font-bold transition-colors shadow-lg"
            >
              Pelajari Lebih Lanjut <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Peran Pengguna -->
    <section class="py-16 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold mb-2">
          Mendukung Kolaborasi dalam Kegiatan Budidaya
        </h2>
        <p class="text-slate-500 mb-10">
          Setiap peran memiliki akses dan tanggung jawab yang berbeda di dalam
          sistem.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <!-- Peran Pemilik -->
          <div
            class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100"
          >
            <div
              class="w-12 h-12 rounded-xl bg-green-100 text-[#288140] flex items-center justify-center text-xl mb-4"
            >
              <i class="fas fa-user-tie" aria-hidden="true"></i>
            </div>
            <h3 class="font-bold text-lg mb-2">Pemilik</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Mengelola lahan, memverifikasi pekerja dan mandor, serta memantau
              budidaya, panen, dan keuangan.
            </p>
          </div>
          <!-- Peran Mandor -->
          <div
            class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100"
          >
            <div
              class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl mb-4"
            >
              <i class="fas fa-clipboard-check" aria-hidden="true"></i>
            </div>
            <h3 class="font-bold text-lg mb-2">Mandor</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Menyusun jadwal dan tugas, memverifikasi laporan pekerjaan, serta
              memantau kondisi lahan dan cuaca.
            </p>
          </div>
          <!-- Peran Pekerja -->
          <div
            class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100"
          >
            <div
              class="w-12 h-12 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-xl mb-4"
            >
              <i class="fas fa-seedling" aria-hidden="true"></i>
            </div>
            <h3 class="font-bold text-lg mb-2">Pekerja</h3>
            <p class="text-sm text-slate-600 leading-relaxed">
              Melihat tugas, mengirim laporan pekerjaan beserta bukti, dan
              memantau pengajuan bergabung ke lahan.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer id="bantuan" class="bg-[#eaf4eb] pt-16 pb-8 border-t border-[#d1ebd4]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-12">
          <div class="sm:col-span-2">
            <div class="flex items-center gap-2 mb-4">
              <i class="fas fa-leaf text-[#288140] text-2xl"></i>
              <span class="font-extrabold text-xl tracking-tight text-slate-800"
                >SIBUCARA<span class="text-[#288140]">PRO</span></span
              >
            </div>
            <p class="text-slate-600 mb-6 max-w-sm">
              Sistem informasi untuk membantu pengelolaan budidaya cabai rawit secara lebih terstruktur.
            </p>
            <div class="flex gap-4">
              <a
                href="#bantuan"
                aria-label="Facebook" class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-[#288140] hover:bg-[#288140] hover:text-white transition-colors shadow-sm"
                ><i class="fab fa-facebook-f"></i
              ></a>
              <a
                href="#bantuan"
                aria-label="Instagram" class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-[#288140] hover:bg-[#288140] hover:text-white transition-colors shadow-sm"
                ><i class="fab fa-instagram"></i
              ></a>
              <a
                href="#bantuan"
                aria-label="YouTube" class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-[#288140] hover:bg-[#288140] hover:text-white transition-colors shadow-sm"
                ><i class="fab fa-youtube"></i
              ></a>
            </div>
          </div>

          <div>
            <h4 class="font-bold text-slate-800 mb-4">Perusahaan</h4>
            <ul class="space-y-3">
              <li>
                <a href="#bantuan" class="text-slate-600 hover:text-[#288140]"
                  >Tentang Kami</a
                >
              </li>
              <li>
                <a href="#bantuan" class="text-slate-600 hover:text-[#288140]"
                  >Karir</a
                >
              </li>
              <li>
                <a href="#bantuan" class="text-slate-600 hover:text-[#288140]">Blog</a>
              </li>
              <li>
                <a href="#bantuan" class="text-slate-600 hover:text-[#288140]"
                  >Mitra</a
                >
              </li>
            </ul>
          </div>

          <div>
            <h4 class="font-bold text-slate-800 mb-4">Bantuan</h4>
            <ul class="space-y-3">
              <li>
                <a href="#bantuan" class="text-slate-600 hover:text-[#288140]"
                  >Pusat Bantuan</a
                >
              </li>
              <li>
                <a href="#bantuan" class="text-slate-600 hover:text-[#288140]"
                  >Syarat & Ketentuan</a
                >
              </li>
              <li>
                <a href="#bantuan" class="text-slate-600 hover:text-[#288140]"
                  >Kebijakan Privasi</a
                >
              </li>
              <li>
                <a href="#bantuan" class="text-slate-600 hover:text-[#288140]"
                  >Hubungi Kami</a
                >
              </li>
            </ul>
          </div>
        </div>

        <div
          class="border-t border-[#d1ebd4] pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left text-sm text-slate-500"
        >
          <p>&copy; {{ date('Y') }} SIBUCARA PRO. Hak cipta dilindungi.</p>
          <div class="flex gap-4">
            <span
              >Dibuat dengan <i class="fas fa-heart text-red-500"></i> di
              Indonesia</span
            >
          </div>
        </div>
      </div>
    </footer>
  </body>
</html>
