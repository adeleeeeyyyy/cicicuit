<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Komperin - SQL vs NoSQL Database Comparison</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen selection:bg-indigo-500 selection:text-white overflow-x-hidden antialiased">

    <!-- Glowing Background blobs -->
    <div class="fixed top-0 left-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>
    <div class="fixed bottom-0 right-1/4 w-96 h-96 bg-emerald-500/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header -->
        <header class="flex flex-col md:flex-row md:items-center md:justify-between border-b border-slate-800/80 pb-6 mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-white flex items-center gap-3">
                    <span class="bg-gradient-to-r from-indigo-500 to-emerald-500 bg-clip-text text-transparent">Komperin DB</span>
                    <span class="text-xs font-mono font-normal px-2.5 py-0.5 rounded-full border border-slate-700 bg-slate-900 text-slate-400">v1.0.0</span>
                </h1>
                <p class="text-sm text-slate-400 mt-1">Dashboard Visualisasi & Perbandingan SQL (PostgreSQL) vs NoSQL (MongoDB)</p>
            </div>
            
            <!-- Connection Status -->
            <div class="flex items-center gap-4 text-xs font-mono">
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-indigo-950/30 border border-indigo-500/30 animate-pulse-postgres">
                    <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                    <span class="text-indigo-300">Postgres: Connected</span>
                </div>
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-emerald-950/30 border border-emerald-500/30 animate-pulse-mongo">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span class="text-emerald-300">MongoDB: Connected</span>
                </div>
            </div>
        </header>

        <!-- Stats Overview Bar -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Postgres Relational Count -->
            <div class="glass-panel postgres-glow rounded-xl p-5 relative overflow-hidden transition-all duration-300 hover:translate-y-[-2px]">
                <div class="absolute right-0 top-0 w-24 h-24 bg-indigo-500/5 rounded-full blur-2xl translate-x-4 -translate-y-4"></div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-indigo-400 font-mono">SQL Relational (Postgres)</h3>
                <div class="mt-4 grid grid-cols-2 gap-2 text-xs">
                    <div><span class="text-slate-400">Categories:</span> <strong id="stat-sql-cat" class="text-white font-mono">0</strong></div>
                    <div><span class="text-slate-400">Products:</span> <strong id="stat-sql-prod" class="text-white font-mono">0</strong></div>
                    <div><span class="text-slate-400">Specs:</span> <strong id="stat-sql-attr" class="text-white font-mono">0</strong></div>
                    <div><span class="text-slate-400">Reviews:</span> <strong id="stat-sql-rev" class="text-white font-mono">0</strong></div>
                </div>
                <div class="mt-3 text-[10px] text-slate-500 border-t border-slate-800/80 pt-2">Normalized table schemas (3 tables, JOINs)</div>
            </div>

            <!-- Postgres JSONB Count -->
            <div class="glass-panel rounded-xl p-5 relative overflow-hidden transition-all duration-300 hover:translate-y-[-2px] border-violet-500/10">
                <div class="absolute right-0 top-0 w-24 h-24 bg-violet-500/5 rounded-full blur-2xl translate-x-4 -translate-y-4"></div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-violet-400 font-mono">SQL Hybrid (Postgres JSONB)</h3>
                <div class="mt-4">
                    <span class="text-slate-400 text-xs">Total Products:</span>
                    <strong id="stat-jsonb-prod" class="text-2xl block text-white font-mono mt-1">0</strong>
                </div>
                <div class="mt-4 text-[10px] text-slate-500 border-t border-slate-800/80 pt-2">Flat schema + JSONB Column (No SQL joins)</div>
            </div>

            <!-- MongoDB Count -->
            <div class="glass-panel mongo-glow rounded-xl p-5 relative overflow-hidden transition-all duration-300 hover:translate-y-[-2px]">
                <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-500/5 rounded-full blur-2xl translate-x-4 -translate-y-4"></div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-400 font-mono">NoSQL Document (MongoDB)</h3>
                <div class="mt-4">
                    <span class="text-slate-400 text-xs">Total Documents:</span>
                    <strong id="stat-mongo-prod" class="text-2xl block text-white font-mono mt-1">0</strong>
                </div>
                <div class="mt-4 text-[10px] text-slate-500 border-t border-slate-800/80 pt-2">Schema-less collections (Embedded reviews/specs)</div>
            </div>
        </section>

        <!-- Navigation Tabs -->
        <nav class="flex border-b border-slate-800 mb-8 overflow-x-auto whitespace-nowrap scrollbar-none">
            <button data-section="overview" class="nav-tab px-5 py-3 border-b-2 border-indigo-500 text-indigo-400 bg-indigo-950/20 text-sm font-medium transition-all hover:text-slate-200">
                Ringkasan Konsep
            </button>
            <button data-section="seeding" class="nav-tab px-5 py-3 border-b-2 border-transparent text-slate-400 hover:text-slate-200 text-sm font-medium transition-all">
                Write Arena (Seeding)
            </button>
            <button data-section="benchmarks" class="nav-tab px-5 py-3 border-b-2 border-transparent text-slate-400 hover:text-slate-200 text-sm font-medium transition-all">
                Read & Aggregation Arena
            </button>
            <button data-section="modeling" class="nav-tab px-5 py-3 border-b-2 border-transparent text-slate-400 hover:text-slate-200 text-sm font-medium transition-all">
                Pemodelan Data
            </button>
            <button data-section="acid" class="nav-tab px-5 py-3 border-b-2 border-transparent text-slate-400 hover:text-slate-200 text-sm font-medium transition-all">
                ACID Transactions (Postgres)
            </button>
            <button data-section="flexibility" class="nav-tab px-5 py-3 border-b-2 border-transparent text-slate-400 hover:text-slate-200 text-sm font-medium transition-all">
                Schema-less Flexibility (MongoDB)
            </button>
        </nav>

        <!-- MAIN SECTIONS -->
        <main>
            
            <!-- SECTION 1: OVERVIEW -->
            <section id="section-overview" class="dashboard-section">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left: SQL -->
                    <div class="glass-panel rounded-xl p-6 border-indigo-500/10">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="p-2 bg-indigo-950 rounded-lg text-indigo-400 border border-indigo-500/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-white">Relational DB (SQL) - PostgreSQL</h2>
                                <p class="text-xs text-indigo-300">Kekuatan pada Relasi, Konsistensi, & ACID</p>
                            </div>
                        </div>
                        
                        <p class="text-sm text-slate-300 leading-relaxed mb-4">
                            PostgreSQL adalah Object-Relational Database (SQL) open-source terkemuka. Data disimpan dalam bentuk <strong>tabel (baris dan kolom)</strong> yang kaku. Relasi antar entitas dihubungkan menggunakan kunci asing (Foreign Keys) untuk meminimalkan redundansi data melalui proses <strong>Normalisasi</strong>.
                        </p>

                        <div class="space-y-3 bg-slate-900/60 rounded-lg p-4 border border-slate-800">
                            <h4 class="text-xs font-bold text-white uppercase tracking-wider font-mono">Kelebihan Eksklusif SQL:</h4>
                            <ul class="text-xs space-y-2 text-slate-400 list-disc list-inside">
                                <li><strong class="text-slate-200">ACID Compliance Penuh</strong>: Transaksi terjamin aman, konsisten, terisolasi, dan permanen (bagus untuk sistem keuangan/order).</li>
                                <li><strong class="text-slate-200">Kueri SQL & Window Functions</strong>: Kueri relasional kompleks dengan JOIN, agregasi analitik, dan windowing functions tingkat tinggi.</li>
                                <li><strong class="text-slate-200">Integritas Data Tinggi</strong>: Constraint (kunci asing, unique index, check) mencegah data sampah masuk.</li>
                                <li><strong class="text-slate-200">Hybrid JSONB</strong>: PostgreSQL mendukung tipe JSONB dengan indexing GIN untuk mendukung kebutuhan semi-terstruktur.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Right: NoSQL -->
                    <div class="glass-panel rounded-xl p-6 border-emerald-500/10">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="p-2 bg-emerald-950 rounded-lg text-emerald-400 border border-emerald-500/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-white">Document-Store (NoSQL) - MongoDB</h2>
                                <p class="text-xs text-emerald-300">Kekuatan pada Skema Fleksibel, Horizontal Scaling, & Performa Tulis</p>
                            </div>
                        </div>
                        
                        <p class="text-sm text-slate-300 leading-relaxed mb-4">
                            MongoDB menyimpan data dalam dokumen mirip-JSON yang disebut <strong>BSON (Binary JSON)</strong>. Struktur data dapat dinamis (tidak memiliki skema wajib/Schema-less). Relasi data sering didefinisikan secara <strong>Denormalisasi</strong> dengan menanamkan sub-dokumen (Embedded Documents) langsung di dalam dokumen utama.
                        </p>

                        <div class="space-y-3 bg-slate-900/60 rounded-lg p-4 border border-slate-800">
                            <h4 class="text-xs font-bold text-white uppercase tracking-wider font-mono">Kelebihan Eksklusif NoSQL:</h4>
                            <ul class="text-xs space-y-2 text-slate-400 list-disc list-inside">
                                <li><strong class="text-slate-200">Schema-less (Tanpa Skema)</strong>: Menyimpan dokumen apa pun tanpa perlu migrasi kolom database terlebih dahulu. Sangat cocok untuk data iteratif cepat.</li>
                                <li><strong class="text-slate-200">Embedded Documents</strong>: Data yang sering diakses bersama disimpan dalam satu dokumen tunggal, mengeliminasi kebutuhan JOIN yang lambat.</li>
                                <li><strong class="text-slate-200">Horizontal Scaling (Sharding)</strong>: Dirancang sejak awal untuk didistribusikan ke ratusan cluster server dengan mudah.</li>
                                <li><strong class="text-slate-200">Aggregation Framework</strong>: Pipeline agregasi yang luar biasa powerful menggunakan operator multi-stage ($match, $group, $project).</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Concept Diagram -->
                <div class="glass-panel rounded-xl p-6 mt-8">
                    <h3 class="text-md font-bold text-white mb-4">Perbandingan Pemodelan Katalog Produk</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-xs font-mono">
                        <div class="bg-slate-900 rounded-lg p-4 border border-slate-800">
                            <span class="text-indigo-400 font-bold block border-b border-slate-800 pb-2 mb-2">// PostgreSQL Relational Schema</span>
                            <span class="text-slate-500">Tabel 1: products</span>
                            <table class="w-full text-[10px] text-left text-slate-400 mb-4 mt-1 border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-800 text-slate-300"><th class="pb-1">id</th><th class="pb-1">title</th><th class="pb-1">price</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td class="py-1">1</td><td class="py-1">Logitech G Pro</td><td class="py-1">$149.99</td></tr>
                                </tbody>
                            </table>
                            <span class="text-slate-500">Tabel 2: product_attributes (EAV model)</span>
                            <table class="w-full text-[10px] text-left text-slate-400 mb-4 mt-1 border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-800 text-slate-300"><th class="pb-1">product_id</th><th class="pb-1">name</th><th class="pb-1">value</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td class="py-1">1</td><td class="py-1">color</td><td class="py-1">Black</td></tr>
                                    <tr><td class="py-1">1</td><td class="py-1">dpi</td><td class="py-1">25600</td></tr>
                                </tbody>
                            </table>
                            <div class="text-[10px] text-indigo-300/80 bg-indigo-950/20 border border-indigo-900/30 rounded p-2 mt-2">
                                *Memerlukan <strong>SQL JOIN</strong> pada 3 tabel untuk mengambil informasi produk, atribut, beserta review-nya.
                            </div>
                        </div>

                        <div class="bg-slate-900 rounded-lg p-4 border border-slate-800">
                            <span class="text-emerald-400 font-bold block border-b border-slate-800 pb-2 mb-2">// MongoDB Document Structure</span>
                            <pre class="text-[10px] text-slate-300 overflow-x-auto leading-relaxed">
{
  "_id": "64b0f9c2d76a2b5357c32026",
  "title": "Logitech G Pro",
  "price": 149.99,
  "attributes": {
    "color": "Black",
    "dpi": 25600
  },
  "reviews": [
    { "reviewer": "Roy", "rating": 5, "comment": "Best mouse!" }
  ]
}</pre>
                            <div class="text-[10px] text-emerald-300/80 bg-emerald-950/20 border border-emerald-900/30 rounded p-2 mt-2">
                                *Satu dokumen lengkap memuat semua data produk. **No Joins Needed**, baca data sekali panggil!
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 2: SEEDING & WRITE BENCHMARK -->
            <section id="section-seeding" class="dashboard-section hidden">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left: Control Panel -->
                    <div class="glass-panel rounded-xl p-6 h-fit">
                        <h3 class="text-lg font-bold text-white mb-4">Seeding Control Panel</h3>
                        <p class="text-sm text-slate-400 mb-6">
                            Bersihkan database dan masukkan data dummy baru dalam jumlah besar untuk menguji kecepatan penulisan (write benchmark) PostgreSQL vs MongoDB.
                        </p>

                        <form id="seed-form" class="space-y-4">
                            <div>
                                <label for="seed-count" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2">Jumlah Data Seeding</label>
                                <select id="seed-count" class="w-full bg-slate-900 border border-slate-800 rounded-lg px-4 py-2.5 text-slate-200 text-sm focus:border-indigo-500 focus:outline-none">
                                    <option value="100">100 Records (Cepat)</option>
                                    <option value="1000">1.000 Records (Sedang)</option>
                                    <option value="3000">3.000 Records (Detail)</option>
                                    <option value="5000">5.000 Records (Uji Stress)</option>
                                </select>
                            </div>

                            <button type="submit" id="seed-submit-btn" class="w-full bg-gradient-to-r from-indigo-600 to-emerald-600 hover:from-indigo-500 hover:to-emerald-500 text-white font-medium text-sm py-3 px-4 rounded-lg shadow-lg hover:shadow-indigo-500/20 active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                                <span>Mulai Seeding & Tes Write</span>
                                <svg id="seed-spinner" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </button>
                        </form>

                        <div class="mt-6 border-t border-slate-800/80 pt-4 space-y-3">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Hasil Terakhir:</h4>
                            <div class="space-y-2 text-xs font-mono">
                                <div class="flex justify-between py-1 border-b border-slate-900"><span class="text-slate-400">SQL Relasional:</span> <strong id="write-rel-time" class="text-indigo-400">0 ms</strong></div>
                                <div class="flex justify-between py-1 border-b border-slate-900"><span class="text-slate-400">SQL Hybrid JSONB:</span> <strong class="text-violet-400" id="write-jsonb-time">0 ms</strong></div>
                                <div class="flex justify-between py-1"><span class="text-slate-400">NoSQL MongoDB:</span> <strong class="text-emerald-400" id="write-mongo-time">0 ms</strong></div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Charts & Explanation -->
                    <div class="glass-panel rounded-xl p-6 lg:col-span-2 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-white mb-2">Grafik Kinerja Penulisan (Write Speed)</h3>
                            <p class="text-xs text-slate-400 mb-6">Waktu lebih rendah adalah lebih baik (ms). Grafik membandingkan waktu yang dibutuhkan untuk menyisipkan data beserta relasi specs dan reviews.</p>
                        </div>
                        
                        <div class="relative h-64 w-full">
                            <canvas id="writeChart"></canvas>
                        </div>

                        <div class="mt-6 text-xs text-slate-400 bg-slate-900/40 p-4 rounded-lg border border-slate-850">
                            <strong>Analisis Penulisan:</strong> MongoDB umumnya jauh lebih cepat untuk operasi penulisan karena menulis satu dokumen denormalisasi utuh dalam satu langkah IO. Di sisi lain, PostgreSQL Relasional memerlukan penulisan ke 3 tabel terpisah (`products`, `product_attributes`, `product_reviews`) dan memvalidasi foreign keys secara berurutan, sehingga menimbulkan overhead transaksi yang lebih besar. PostgreSQL JSONB memangkas overhead relational join, namun tetap memproses overhead database relasional.
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 3: READ & AGGREGATION BENCHMARKS -->
            <section id="section-benchmarks" class="dashboard-section hidden">
                <!-- Buttons Panel -->
                <div class="glass-panel rounded-xl p-6 mb-8 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div>
                        <h3 class="text-md font-bold text-white">Kueri Benchmark Control Center</h3>
                        <p class="text-xs text-slate-400">Jalankan pengujian kueri kompleks untuk menguji performa pembacaan dan analisis data agregasi.</p>
                    </div>
                    
                    <div class="flex flex-wrap gap-4">
                        <button id="run-read-benchmark" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium text-sm py-2.5 px-5 rounded-lg active:scale-[0.98] transition-all flex items-center gap-2">
                            <span>Jalankan Tes Baca (Read)</span>
                            <svg id="read-spinner" class="animate-spin h-4 w-4 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                        
                        <button id="run-agg-benchmark" class="bg-emerald-600 hover:bg-emerald-500 text-white font-medium text-sm py-2.5 px-5 rounded-lg active:scale-[0.98] transition-all flex items-center gap-2">
                            <span>Jalankan Tes Agregasi</span>
                            <svg id="agg-spinner" class="animate-spin h-4 w-4 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Read Charts Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Chart 1: Simple Read -->
                    <div class="glass-panel rounded-xl p-5 flex flex-col justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-white">1. Kueri Sederhana</h4>
                            <p class="text-[10px] text-slate-400 mb-4">Mencari produk berdasarkan rentang harga ($100 - $500)</p>
                        </div>
                        <div class="relative h-44 w-full">
                            <canvas id="simpleReadChart"></canvas>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-900 flex justify-between text-[11px] font-mono">
                            <span class="text-indigo-400">SQL: <strong id="read-simple-rel">0 ms</strong></span>
                            <span class="text-violet-400">JSONB: <strong id="read-simple-jsonb">0 ms</strong></span>
                            <span class="text-emerald-400">Mongo: <strong id="read-simple-mongo">0 ms</strong></span>
                        </div>
                    </div>

                    <!-- Chart 2: Eager/Join Read -->
                    <div class="glass-panel rounded-xl p-5 flex flex-col justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-white">2. Relasional JOIN / Eager</h4>
                            <p class="text-[10px] text-slate-400 mb-4">Mengambil data produk lengkap beserta seluruh ulasannya (reviews)</p>
                        </div>
                        <div class="relative h-44 w-full">
                            <canvas id="joinReadChart"></canvas>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-900 flex justify-between text-[11px] font-mono">
                            <span class="text-indigo-400">SQL: <strong id="read-join-rel">0 ms</strong></span>
                            <span class="text-violet-400">JSONB: <strong id="read-join-jsonb">0 ms</strong></span>
                            <span class="text-emerald-400">Mongo: <strong id="read-join-mongo">0 ms</strong></span>
                        </div>
                    </div>

                    <!-- Chart 3: Nested Attribute Search -->
                    <div class="glass-panel rounded-xl p-5 flex flex-col justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-white">3. Kueri Atribut Dinamis</h4>
                            <p class="text-[10px] text-slate-400 mb-4">Mencari produk yang memiliki spesifikasi warna "Midnight Black"</p>
                        </div>
                        <div class="relative h-44 w-full">
                            <canvas id="nestedReadChart"></canvas>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-900 flex justify-between text-[11px] font-mono">
                            <span class="text-indigo-400">SQL: <strong id="read-nested-rel">0 ms</strong></span>
                            <span class="text-violet-400">JSONB: <strong id="read-nested-jsonb">0 ms</strong></span>
                            <span class="text-emerald-400">Mongo: <strong id="read-nested-mongo">0 ms</strong></span>
                        </div>
                    </div>
                </div>

                <!-- Aggregation Arena Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Agg Chart -->
                    <div class="glass-panel rounded-xl p-6 flex flex-col justify-between lg:col-span-1">
                        <div>
                            <h3 class="text-md font-bold text-white mb-2">Performa Kueri Analitis (Aggregation)</h3>
                            <p class="text-xs text-slate-400 mb-4">Mendapatkan rata-rata rating ulasan (reviews) dan total produk unik per kategori.</p>
                        </div>
                        <div class="relative h-56 w-full">
                            <canvas id="aggChart"></canvas>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-900 flex justify-between text-xs font-mono">
                            <span class="text-indigo-400">SQL: <strong id="agg-rel">0 ms</strong></span>
                            <span class="text-violet-400">JSONB: <strong id="agg-jsonb">0 ms</strong></span>
                            <span class="text-emerald-400">Mongo: <strong id="agg-mongo">0 ms</strong></span>
                        </div>
                    </div>

                    <!-- Agg Result Data Table -->
                    <div class="glass-panel rounded-xl p-6 lg:col-span-2 flex flex-col justify-between">
                        <div>
                            <h3 class="text-md font-bold text-white mb-2">Hasil Output Kueri Agregasi</h3>
                            <p class="text-xs text-slate-400 mb-4">Hasil kueri GROUP BY Postgres SQL vs pipeline aggregation unwind MongoDB.</p>
                        </div>
                        
                        <div class="overflow-x-auto border border-slate-800 rounded-lg grow">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-900 border-b border-slate-800 text-xs text-slate-400 font-mono">
                                        <th class="py-2.5 px-4">Kategori Produk</th>
                                        <th class="py-2.5 px-4 text-center">SQL Avg Rating (Count)</th>
                                        <th class="py-2.5 px-4 text-center">NoSQL Avg Rating (Count)</th>
                                    </tr>
                                </thead>
                                <tbody id="agg-results-table">
                                    <tr class="border-b border-slate-800 text-slate-500 text-xs">
                                        <td colspan="3" class="py-12 text-center italic">Klik button "Jalankan Tes Agregasi" di atas untuk menampilkan hasil.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4 text-[10px] text-slate-400 bg-slate-900/30 p-3 rounded border border-slate-800/80">
                            <strong>Analisis Agregasi:</strong> Pada SQL Relasional, agregasi dihitung dengan menggabungkan (JOIN) tabel produk dan ulasan lalu memproses `GROUP BY`. Pada MongoDB, agregasi diproses dengan pipeline `$unwind` untuk membongkar sub-dokumen array ulasan lalu mengeksekusi `$group`.
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 4: DATA MODELING COMPARISON -->
            <section id="section-modeling" class="dashboard-section hidden">
                <div class="glass-panel rounded-xl p-6">
                    <h3 class="text-lg font-bold text-white mb-2">Visualisasi Perbedaan Desain Skema</h3>
                    <p class="text-xs text-slate-400 mb-6">Melihat bagaimana satu entitas produk katalog e-commerce yang sama didefinisikan di Postgres (Relational & JSONB) dan MongoDB.</p>
                    
                    <!-- Code view tabs -->
                    <div class="flex gap-2 mb-4">
                        <button data-view="sql-rel" class="schema-tab bg-indigo-600 text-white text-xs font-mono py-2 px-4 rounded transition-all">
                            Postgres SQL Relational (DDL)
                        </button>
                        <button data-view="sql-jsonb" class="schema-tab bg-slate-800 text-slate-300 text-xs font-mono py-2 px-4 rounded transition-all">
                            Postgres SQL Hybrid (JSONB Table)
                        </button>
                        <button data-view="nosql-mongo" class="schema-tab bg-slate-800 text-slate-300 text-xs font-mono py-2 px-4 rounded transition-all">
                            MongoDB Document (JSON)
                        </button>
                    </div>

                    <!-- Code Viewer Contents -->
                    <div class="bg-slate-900 rounded-lg p-5 border border-slate-800 font-mono text-xs overflow-x-auto text-slate-300 max-h-[480px] overflow-y-auto">
                        <!-- VIEW 1: SQL REL -->
                        <div id="view-sql-rel" class="schema-view space-y-4">
                            <div>
                                <span class="text-slate-500 block mb-1">-- 1. Tabel Kategori</span>
                                <pre class="text-indigo-300">
CREATE TABLE categories (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);</pre>
                            </div>
                            <div>
                                <span class="text-slate-500 block mb-1">-- 2. Tabel Produk</span>
                                <pre class="text-indigo-300">
CREATE TABLE products (
    id BIGSERIAL PRIMARY KEY,
    category_id BIGINT REFERENCES categories(id) ON DELETE CASCADE,
    title VARCHAR(255) NOT NULL,
    sku VARCHAR(255) UNIQUE NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);</pre>
                            </div>
                            <div>
                                <span class="text-slate-500 block mb-1">-- 3. Tabel Atribut (EAV Model untuk specs dinamis)</span>
                                <pre class="text-indigo-300">
CREATE TABLE product_attributes (
    id BIGSERIAL PRIMARY KEY,
    product_id BIGINT REFERENCES products(id) ON DELETE CASCADE,
    name VARCHAR(255) NOT NULL,
    value VARCHAR(255) NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
CREATE INDEX idx_attributes ON product_attributes(product_id, name);</pre>
                            </div>
                            <div>
                                <span class="text-slate-500 block mb-1">-- 4. Tabel Ulasan (Reviews)</span>
                                <pre class="text-indigo-300">
CREATE TABLE product_reviews (
    id BIGSERIAL PRIMARY KEY,
    product_id BIGINT REFERENCES products(id) ON DELETE CASCADE,
    reviewer_name VARCHAR(255) NOT NULL,
    rating SMALLINT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);</pre>
                            </div>
                        </div>

                        <!-- VIEW 2: SQL JSONB -->
                        <div id="view-sql-jsonb" class="schema-view hidden">
                            <span class="text-slate-500 block mb-2">-- Tabel Produk Hybrid JSONB --
-- Memperbolehkan kolom skema dinamis (specs & reviews) dalam satu kolom JSONB
-- Sembari mempertahankan integritas ACID tabel relational pada kolom utama.</span>
                            <pre class="text-violet-300">
CREATE TABLE products_jsonb (
    id BIGSERIAL PRIMARY KEY,
    category_name VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL,
    sku VARCHAR(255) UNIQUE NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    data JSONB NOT NULL, -- Menyimpan {"attributes": {"color": "Red", "brand": "Sony"}, "reviews": [...]}
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

-- Indexing GIN pada kolom JSONB untuk pencarian supercepat
CREATE INDEX idx_products_jsonb_data ON products_jsonb USING gin (data);
CREATE INDEX idx_products_jsonb_attrs ON products_jsonb USING gin ((data->'attributes'));
                            </pre>
                        </div>

                        <!-- VIEW 3: MONGO -->
                        <div id="view-nosql-mongo" class="schema-view hidden">
                            <span class="text-slate-500 block mb-2">// MongoDB Document Representation (BSON/JSON)
// MongoDB sepenuhnya dinamis. Satu dokumen mencakup semua informasi (Denormalisasi).
// Tidak diperlukan pembuatan tabel awal (skema-less).</span>
                            <pre class="text-emerald-300">
{
    "_id": ObjectId("64b0f9c2d76a2b5357c32026"),
    "category_name": "Electronics",
    "title": "Logitech G Pro Mouse",
    "sku": "LOG-19283-GP",
    "price": 149.99,
    "description": "Mouse gaming nirkabel ultra-ringan kelas kompetisi.",
    "attributes": {
        "color": "Midnight Black",
        "brand": "Logitech",
        "dpi": "25600 DPI",
        "sensor": "HERO 25K",
        "weight": "63 grams" // Atribut bebas disisipkan kapan saja tanpa migrasi
    },
    "reviews": [
        {
            "reviewer_name": "Rian Gautama",
            "rating": 5,
            "comment": "Sensors are insane, battery life is amazing.",
            "created_at": ISODate("2026-07-14T14:32:00.000Z")
        },
        {
            "reviewer_name": "Ani Wijaya",
            "rating": 4,
            "comment": "Nice grip, but a bit expensive.",
            "created_at": ISODate("2026-07-10T09:15:00.000Z")
        }
    ],
    "created_at": ISODate("2026-07-14T15:00:00.000Z"),
    "updated_at": ISODate("2026-07-14T15:00:00.000Z")
}</pre>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 5: POSTGRES ACID TRANSACTION SANDBOX -->
            <section id="section-acid" class="dashboard-section hidden">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left Column: ACID Info -->
                    <div class="glass-panel rounded-xl p-6 h-fit border-indigo-500/10">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="p-2 bg-indigo-950 rounded-lg text-indigo-400 border border-indigo-500/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </span>
                            <h3 class="text-md font-bold text-white">ACID Integrity Sandbox</h3>
                        </div>
                        
                        <p class="text-xs text-slate-400 leading-relaxed mb-4">
                            Transaksi database relasional menganut prinsip **ACID**: Atomicity (Semua sukses atau tidak sama sekali), Consistency (Konsistensi aturan/skema), Isolation (Transaksi terisolasi satu sama lain), dan Durability (Data aman tersimpan setelah commit).
                        </p>

                        <div class="bg-slate-900/60 rounded-lg p-4 border border-slate-800 space-y-4 text-xs mb-6">
                            <div class="flex items-center justify-between">
                                <label for="tx-trigger-fail" class="font-medium text-slate-300">Simulasikan Kesalahan/Error</label>
                                <div class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="tx-trigger-fail" class="sr-only peer">
                                    <div class="w-9 h-5 bg-slate-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-slate-400 after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-indigo-600 peer-checked:after:bg-white"></div>
                                </div>
                            </div>
                            <p class="text-[10px] text-slate-500">
                                Jika diaktifkan, kueri akan sengaja memicu kegagalan integritas foreign key (memasukkan review untuk produk yang tidak valid). Perhatikan bagaimana seluruh rangkaian operasi transaksi dibatalkan sepenuhnya (Rollback).
                            </p>
                        </div>

                        <button type="button" id="run-tx-btn" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-medium text-sm py-3 px-4 rounded-lg active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <span>Jalankan Transaksi ACID</span>
                        </button>
                    </div>

                    <!-- Right Column: Interactive Console -->
                    <div class="glass-panel rounded-xl p-6 lg:col-span-2 flex flex-col h-[400px]">
                        <h4 class="text-sm font-bold text-white mb-2">Emulator Output Log Engine (PostgreSQL Console)</h4>
                        <p class="text-xs text-slate-400 mb-4">Log di bawah memperlihatkan instruksi baris-demi-baris yang dijalankan PostgreSQL DBMS secara real-time.</p>
                        
                        <!-- Console area -->
                        <div id="tx-console" class="grow bg-slate-950 border border-slate-800 rounded-lg p-4 overflow-y-auto space-y-1.5 scrollbar-thin">
                            <div class="font-mono text-xs text-slate-500 italic">Siap menerima instruksi transaksi. Klik button "Jalankan Transaksi ACID" di sebelah kiri...</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 6: MONGODB SCHEMA-LESS FLEXIBILITY SANDBOX -->
            <section id="section-flexibility" class="dashboard-section hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left: Dynamic Document Builder -->
                    <div class="glass-panel rounded-xl p-6 border-emerald-500/10 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3 mb-4">
                                <span class="p-2 bg-emerald-950 rounded-lg text-emerald-400 border border-emerald-500/20">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </span>
                                <h3 class="text-md font-bold text-white">Dynamic Schema Document Builder</h3>
                            </div>
                            <p class="text-xs text-slate-400 mb-6">
                                MongoDB memperbolehkan penyisipan dokumen dengan properti dan struktur data baru yang berbeda secara instan, tanpa merubah schema database atau menjalankan perintah `ALTER TABLE`.
                            </p>

                            <!-- Core Document Fields -->
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Nama Produk</label>
                                    <input type="text" id="mongo-doc-title" value="Kamera Mirrorless Sony Alpha" class="w-full bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-slate-200 text-sm focus:border-emerald-500 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Harga ($)</label>
                                    <input type="number" id="mongo-doc-price" value="1299.99" class="w-full bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-slate-200 text-sm focus:border-emerald-500 focus:outline-none">
                                </div>
                            </div>
                            <div class="mb-6">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Kategori</label>
                                <input type="text" id="mongo-doc-category" value="Electronics" class="w-full bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-slate-200 text-sm focus:border-emerald-500 focus:outline-none">
                            </div>

                            <!-- Dynamic Field Title & Button -->
                            <div class="flex items-center justify-between border-t border-slate-800/80 pt-4 mb-4">
                                <span class="text-xs font-bold text-slate-300 uppercase tracking-wider">Atribut Tambahan Dinamis</span>
                                <button type="button" id="mongo-add-field" class="bg-emerald-950 hover:bg-emerald-900 text-emerald-400 border border-emerald-800/50 hover:border-emerald-600 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    <span>Tambah Bidang Properti</span>
                                </button>
                            </div>

                            <!-- Dynamic fields row containers -->
                            <div id="mongo-fields-container" class="max-h-48 overflow-y-auto pr-1">
                                <!-- Default Dynamic specs -->
                                <div class="flex items-center gap-3 dynamic-field-row mb-3">
                                    <input type="text" value="sensor_type" placeholder="Key" class="bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-slate-200 text-sm flex-1 font-mono focus:border-emerald-500 focus:outline-none">
                                    <input type="text" value="Full-Frame CMOS" placeholder="Value" class="bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-slate-200 text-sm flex-1 focus:border-emerald-500 focus:outline-none">
                                    <button type="button" class="mongo-remove-field bg-slate-800 hover:bg-rose-950 text-slate-400 hover:text-rose-400 border border-slate-700 hover:border-rose-900/50 p-2 rounded-lg transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                                <div class="flex items-center gap-3 dynamic-field-row mb-3">
                                    <input type="text" value="megapixels" placeholder="Key" class="bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-slate-200 text-sm flex-1 font-mono focus:border-emerald-500 focus:outline-none">
                                    <input type="text" value="33.0 MP" placeholder="Value" class="bg-slate-900 border border-slate-800 rounded-lg px-3 py-2 text-slate-200 text-sm flex-1 focus:border-emerald-500 focus:outline-none">
                                    <button type="button" class="mongo-remove-field bg-slate-800 hover:bg-rose-950 text-slate-400 hover:text-rose-400 border border-slate-700 hover:border-rose-900/50 p-2 rounded-lg transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="button" id="mongo-save-doc" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-medium text-sm py-3 px-4 rounded-lg active:scale-[0.98] transition-all flex items-center justify-center gap-2 mt-6">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            <span>Simpan Dokumen ke MongoDB</span>
                        </button>
                    </div>

                    <!-- Right: Stored JSON Console Viewer -->
                    <div class="glass-panel rounded-xl p-6 flex flex-col justify-between h-[500px]">
                        <div>
                            <h4 class="text-sm font-bold text-white mb-1">Dokumen Tersimpan di Database</h4>
                            <p class="text-xs text-slate-400 mb-4">MongoDB akan secara otomatis menetapkan pengidentifikasi unik `_id` bertipe `ObjectId` pada BSON document yang terbuat.</p>
                        </div>

                        <div class="grow bg-slate-950 border border-slate-800 rounded-lg p-4 overflow-auto scrollbar-thin">
                            <pre id="mongo-stored-json" class="font-mono text-xs text-slate-400 text-left">
// Dokumen yang baru disimpan akan muncul di sini setelah Anda mengklik tombol simpan di sebelah kiri.
// Perhatikan bagaimana property dinamis tersimpan sukses tanpa perlu migrasi.</pre>
                        </div>
                    </div>
                </div>
            </section>
            
        </main>

        <!-- Footer -->
        <footer class="mt-16 border-t border-slate-900 pt-6 text-center text-xs text-slate-500">
            <p>Antigravity Pair Programming Application. &copy; 2026. Made with Tailwind CSS v4 & Chart.js.</p>
        </footer>

    </div>
</body>
</html>
