<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Momiasi Analytics Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/PapaParse/5.4.1/papaparse.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simple-icons/9.0.0/simple-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        momiteal: '#00a28e',
                        momipink: '#d53c82',
                        primary: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.4s ease-out',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': {
                                opacity: '0'
                            },
                            '100%': {
                                opacity: '1'
                            },
                        },
                        slideUp: {
                            '0%': {
                                transform: 'translateY(20px)',
                                opacity: '0'
                            },
                            '100%': {
                                transform: 'translateY(0)',
                                opacity: '1'
                            },
                        }
                    }
                }
            }
        }
    </script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        * {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        *::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        *::-webkit-scrollbar-track {
            background: transparent;
        }

        *::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 20px;
        }

        *::-webkit-scrollbar-thumb:hover {
            background-color: #94a3b8;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.1);
        }

        .stat-card {
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #00a28e, #2dd4bf);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .dropzone-highlight {
            border-color: #00a28e !important;
            background: rgba(0, 162, 142, 0.05) !important;
            transform: scale(1.01);
        }

        .gradient-text {
            background: linear-gradient(135deg, #00a28e, #2dd4bf);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .pulse-dot {
            animation: pulse-dot 2s ease-in-out infinite;
        }

        @keyframes pulse-dot {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.5;
                transform: scale(1.5);
            }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 via-white to-slate-50/80 font-sans text-slate-800 min-h-screen flex">

    <!-- SIDEBAR -->
    <aside
        class="w-72 bg-white/80 backdrop-blur-lg border-r border-slate-200/60 flex flex-col justify-between hidden md:flex z-20 shadow-sm">
        <div>
            <div class="h-20 flex items-center px-7 border-b border-slate-100/80">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-momiteal to-primary-400 flex items-center justify-center shadow-lg shadow-momiteal/20">
                        <span class="text-white text-xl font-black">M</span>
                    </div>
                    <div>
                        <div class="text-xl font-extrabold tracking-tight">
                            <span class="text-momiteal">momi</span><span class="text-momipink">asi</span>
                        </div>
                        <span class="text-[9px] font-medium text-slate-400 uppercase tracking-widest">Analytics
                            Hub</span>
                    </div>
                </div>
            </div>
            <nav class="p-5 space-y-1.5">
                <a href="#"
                    class="flex items-center space-x-3 text-momiteal bg-gradient-to-r from-momiteal/10 to-primary-50/50 px-4 py-3 rounded-xl font-semibold text-sm transition-all group border border-momiteal/20">
                    <span class="text-lg group-hover:scale-110 transition-transform">📊</span>
                    <span>Dashboard Analyst</span>
                    <span
                        class="ml-auto text-[8px] bg-momiteal/20 text-momiteal px-2 py-0.5 rounded-full font-bold uppercase">Live</span>
                </a>
                <a href="#"
                    class="flex items-center space-x-3 text-slate-500 hover:text-slate-700 px-4 py-3 rounded-xl font-medium text-sm transition-all hover:bg-slate-50/80">
                    <span class="text-lg">📦</span>
                    <span>Products</span>
                </a>
                <a href="#"
                    class="flex items-center space-x-3 text-slate-500 hover:text-slate-700 px-4 py-3 rounded-xl font-medium text-sm transition-all hover:bg-slate-50/80">
                    <span class="text-lg">👥</span>
                    <span>Customers</span>
                </a>
                <a href="#"
                    class="flex items-center space-x-3 text-slate-500 hover:text-slate-700 px-4 py-3 rounded-xl font-medium text-sm transition-all hover:bg-slate-50/80">
                    <span class="text-lg">⚙️</span>
                    <span>Settings</span>
                </a>
            </nav>
        </div>

        <div class="p-5 border-t border-slate-100/80 space-y-3 bg-gradient-to-b from-transparent to-slate-50/50">
            <div class="bg-gradient-to-r from-rose-50 to-rose-50/30 rounded-xl p-4 border border-rose-100/60">
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 rounded-full bg-rose-500 pulse-dot"></div>
                    <span class="text-[10px] font-bold text-rose-600 uppercase tracking-wider">System Status</span>
                </div>
                <p class="text-[10px] text-rose-400/80 mt-1">All systems operational</p>
            </div>

            <form action="{{ route('destroy.data') }}" method="POST" id="formDestroy">
                @csrf
                @method('DELETE')
                <button type="button" onclick="confirmDestroy()"
                    class="w-full flex items-center justify-center space-x-2 bg-rose-50/80 text-rose-600 hover:bg-rose-100/80 font-semibold text-xs py-3 rounded-xl transition-all border border-rose-100/60 hover:border-rose-200">
                    <i class="fas fa-trash-alt text-[10px]"></i>
                    <span>Reset Semua Data</span>
                </button>
            </form>

            <form action="/logout" method="POST">
                @csrf
                <button type="submit"
                    class="w-full text-center py-2.5 text-[10px] font-semibold uppercase tracking-wider text-slate-400 hover:text-slate-600 transition-colors flex items-center justify-center space-x-2">
                    <i class="fas fa-sign-out-alt text-[10px]"></i>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 overflow-y-auto min-h-screen">
        <!-- HEADER -->
        <header
            class="h-20 bg-white/80 backdrop-blur-lg border-b border-slate-200/60 px-8 flex items-center justify-between sticky top-0 z-20 shadow-sm">
            <div class="flex items-center space-x-4">
                <div>
                    <h1 class="text-xl font-black text-slate-900 tracking-tight flex items-center space-x-2">
                        <span>Performance Financial</span>
                        <span
                            class="bg-gradient-to-r from-emerald-400 to-momiteal px-2 py-0.5 rounded-lg text-[10px] text-white font-bold uppercase">Overview</span>
                    </h1>
                    <p class="text-xs text-slate-400 hidden sm:block font-medium">Pantau pergerakan omset, modal, dan
                        laba bersih secara real-time</p>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <div
                    class="flex items-center space-x-1 text-xs text-slate-400 bg-slate-50 px-3 py-1.5 rounded-full border border-slate-200/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 pulse-dot"></span>
                    <span class="font-medium">Live</span>
                </div>

                <form action="{{ route('dashboard') }}" method="GET"
                    class="flex items-center space-x-2 bg-slate-50/80 p-1.5 rounded-xl border border-slate-200/60 backdrop-blur-sm">
                    <div class="flex items-center pl-2 text-slate-400">
                        <i class="fas fa-calendar-alt text-[11px]"></i>
                    </div>
                    <input type="text" id="daterange" name="daterange" value="{{ request('daterange') }}"
                        placeholder="Filter Tanggal..."
                        class="bg-transparent text-xs font-medium text-slate-600 px-2 py-1 outline-none w-44 placeholder:text-slate-400">
                    <button type="submit"
                        class="bg-gradient-to-r from-momiteal to-primary-500 text-white shadow-md shadow-momiteal/20 px-3 py-1.5 rounded-lg text-xs font-bold transition-all hover:shadow-lg hover:shadow-momiteal/30 hover:scale-105">
                        <i class="fas fa-filter text-[10px] mr-1"></i> Filter
                    </button>
                    @if (request('daterange'))
                        <a href="{{ route('dashboard') }}" class="text-xs text-rose-500 font-bold pr-2 hover:underline">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </form>
            </div>
        </header>

        <div class="p-8 max-w-7xl mx-auto space-y-8">

            <!-- IMPORT SECTION -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden animate-fade-in">
                <div class="bg-gradient-to-r from-primary-50/50 to-transparent px-6 py-4 border-b border-slate-200/60">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                                <i class="fas fa-upload text-momiteal"></i>
                                <span>Import Data Penjualan</span>
                            </h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">
                                Drag & drop file CSV Shopee atau TikTok. Sistem akan mendeteksi channel secara otomatis.
                            </p>
                        </div>
                        <div class="flex items-center space-x-1 text-[10px] text-slate-400">
                            <i class="fas fa-info-circle"></i>
                            <span>CSV Only</span>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <form id="uploadForm" action="{{ route('import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="channelType" name="channel_type" value="">

                        <div id="dropzone"
                            class="relative border-2 border-dashed border-slate-300 rounded-2xl p-12 text-center cursor-pointer transition-all duration-300 hover:border-momiteal hover:bg-primary-50/30 group">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-primary-50/0 to-primary-50/0 group-hover:from-primary-50/20 group-hover:to-transparent rounded-2xl transition-all duration-500">
                            </div>

                            <div class="relative z-10">
                                <div class="text-6xl mb-4 group-hover:scale-110 transition-transform duration-300">
                                    <i class="fas fa-cloud-upload-alt text-slate-300 group-hover:text-momiteal"></i>
                                </div>
                                <h4
                                    class="font-bold text-slate-700 text-lg group-hover:text-momiteal transition-colors">
                                    Drag & Drop CSV Disini
                                </h4>
                                <p class="text-xs text-slate-400 mt-2 font-medium">
                                    atau klik untuk memilih file
                                </p>
                                <div
                                    class="mt-3 inline-flex items-center space-x-1 text-[10px] text-slate-400 bg-slate-50 px-3 py-1 rounded-full border border-slate-200/60">
                                    <i class="fas fa-file-csv"></i>
                                    <span>.csv supported</span>
                                </div>
                                <input type="file" id="csvFile" name="file" accept=".csv" class="hidden">
                            </div>
                        </div>

                        <!-- Preview Section -->
                        <div id="previewSection" class="hidden mt-6 animate-slide-up">
                            <div
                                class="bg-gradient-to-r from-slate-50/50 to-transparent rounded-xl p-4 border border-slate-200/60">
                                <div class="flex items-center justify-between flex-wrap gap-3">
                                    <div class="flex items-center space-x-4 flex-wrap gap-2">
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-table text-momiteal"></i>
                                            <h4 class="font-bold text-sm text-slate-700">Preview Data</h4>
                                        </div>
                                        <span id="rowCount"
                                            class="text-xs text-slate-400 bg-white px-3 py-1 rounded-full border border-slate-200/60 font-medium"></span>
                                        <span id="channelDetected"
                                            class="text-xs font-bold px-3 py-1 rounded-full border"></span>
                                    </div>
                                    <div class="flex items-center space-x-2 flex-wrap gap-2">
                                        <!-- Tombol Manual Switch -->
                                        <div id="manualSwitchButtons" class="hidden flex items-center space-x-1">
                                            <span class="text-[9px] text-slate-400 font-medium">Ganti:</span>
                                            <button type="button" onclick="setChannel('shopee')"
                                                class="text-[9px] font-bold px-2.5 py-1 rounded-full bg-orange-50 text-orange-600 border border-orange-200 hover:bg-orange-100 transition-colors">
                                                🛒 Shopee
                                            </button>
                                            <button type="button" onclick="setChannel('tiktok')"
                                                class="text-[9px] font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-800 border border-slate-200 hover:bg-slate-200 transition-colors">
                                                🎵 TikTok
                                            </button>
                                        </div>
                                        <button type="button" onclick="cancelUpload()"
                                            class="px-4 py-2 text-xs font-bold text-slate-600 bg-white hover:bg-slate-50 rounded-xl transition-all border border-slate-200/60 shadow-sm hover:shadow">
                                            <i class="fas fa-times mr-1.5"></i> Batal
                                        </button>
                                        <button type="submit" id="uploadButton"
                                            class="px-5 py-2 text-xs font-bold text-white bg-gradient-to-r from-momiteal to-primary-500 hover:from-momiteal/90 hover:to-primary-600 rounded-xl transition-all shadow-lg shadow-momiteal/20 hover:shadow-xl hover:shadow-momiteal/30 flex items-center space-x-2">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <span>Upload ke Database</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="mt-3 overflow-x-auto border rounded-xl border-slate-200/60 shadow-sm max-h-80 overflow-y-auto">
                                <table class="w-full text-left text-xs" id="previewTable">
                                    <thead class="bg-slate-50/80 border-b border-slate-200/60 sticky top-0">
                                        <tr id="previewHeader"></tr>
                                    </thead>
                                    <tbody id="previewBody" class="divide-y divide-slate-100"></tbody>
                                </table>
                            </div>
                        </div>
                    </form>

                    <!-- Loading Indicator -->
                    <div id="loadingIndicator" class="hidden mt-4">
                        <div class="flex items-center justify-center space-x-4 py-6">
                            <div class="relative">
                                <div
                                    class="animate-spin rounded-full h-8 w-8 border-4 border-momiteal/20 border-t-momiteal">
                                </div>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-slate-600">Memproses data...</span>
                                <p class="text-[10px] text-slate-400 mt-0.5">Mohon tunggu sebentar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATS CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 animate-fade-in">
                <div class="stat-card bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm card-hover">
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider block">Gross
                                Revenue</span>
                            <h4 class="text-2xl font-extrabold text-slate-900 mt-2">Rp
                                {{ number_format($totalOmset ?? 0, 0, ',', '.') }}</h4>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center">
                            <i class="fas fa-wallet text-emerald-600 text-lg"></i>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-50 flex items-center justify-between">
                        <span class="text-[10px] text-slate-400 font-medium">Total omset kotor</span>
                        <span
                            class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-lg">Omset</span>
                    </div>
                </div>

                <div class="stat-card bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm card-hover">
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider block">Total
                                Modal</span>
                            <h4 class="text-2xl font-extrabold text-amber-600 mt-2">Rp
                                {{ number_format($totalModal ?? 0, 0, ',', '.') }}</h4>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                            <i class="fas fa-coins text-amber-600 text-lg"></i>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-50 flex items-center justify-between">
                        <span class="text-[10px] text-slate-400 font-medium">Pengeluaran pokok</span>
                        <span
                            class="text-[10px] font-bold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-lg">HPP</span>
                    </div>
                </div>

                <div
                    class="stat-card bg-gradient-to-br from-emerald-50/30 to-white p-6 rounded-2xl border border-emerald-100/60 shadow-sm card-hover ring-1 ring-emerald-100/30">
                    <div class="flex items-start justify-between">
                        <div>
                            <span
                                class="text-[10px] font-extrabold uppercase text-emerald-600 tracking-wider block">Net
                                Profit</span>
                            <h4 class="text-2xl font-black text-emerald-700 mt-2">Rp
                                {{ number_format($totalProfit ?? 0, 0, ',', '.') }}</h4>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-100/60 flex items-center justify-center">
                            <i class="fas fa-chart-line text-emerald-600 text-lg"></i>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-emerald-100/40 flex items-center justify-between">
                        <span class="text-[10px] text-emerald-600 font-medium">Sisa keuntungan bersih</span>
                        <span
                            class="text-[9px] font-bold text-white bg-emerald-500 px-2.5 py-1 rounded-lg uppercase">Murni</span>
                    </div>
                </div>

                <div class="stat-card bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm card-hover">
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-400 tracking-wider block">Total
                                Diskon</span>
                            <h4 class="text-2xl font-extrabold text-rose-600 mt-2">Rp
                                {{ number_format($totalDiskon ?? 0, 0, ',', '.') }}</h4>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center">
                            <i class="fas fa-tags text-rose-500 text-lg"></i>
                        </div>
                    </div>
                    <div class="pt-4 mt-3 border-t border-slate-50 flex items-center justify-between">
                        <span class="text-[10px] text-slate-400 font-medium">Akumulasi diskon</span>
                        <span
                            class="text-[10px] font-bold text-rose-500 bg-rose-50 px-2.5 py-1 rounded-lg">Diskon</span>
                    </div>
                </div>
            </div>

            <!-- CHANNEL BREAKDOWN -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 animate-fade-in">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/60 shadow-sm card-hover">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div
                                class="w-12 h-12 rounded-xl bg-gradient-to-br from-orange-400 to-orange-500 flex items-center justify-center shadow-lg shadow-orange-500/20">
                                <svg class="w-7 h-7 text-white" viewBox="0 0 109.59 122.88" fill="currentColor">
                                    <path d="M74.98,91.98C76.15,82.36,69.96,76.22,53.6,71c-7.92-2.7-11.66-6.24-11.57-11.12
                        c0.33-5.4,5.36-9.34,12.04-9.47c4.63,0.09,9.77,1.22,14.76,4.56c0.59,0.37,1.01,0.32,1.35-0.2
                        c0.46-0.74,1.61-2.53,2-3.17c0.26-0.42,0.31-0.96-0.35-1.44c-0.95-0.7-3.6-2.13-5.03-2.72
                        c-3.88-1.62-8.23-2.64-12.86-2.63c-9.77,0.04-17.47,6.22-18.12,14.47c-0.42,5.95,2.53,10.79,8.86,14.47
                        c1.34,0.78,8.6,3.67,11.49,4.57c9.08,2.83,13.8,7.9,12.69,13.81c-1.01,5.36-6.65,8.83-14.43,8.93
                        c-6.17-0.24-11.71-2.75-16.02-6.1c-0.11-0.08-0.65-0.5-0.72-0.56c-0.53-0.42-1.11-0.39-1.47,0.15
                        c-0.26,0.4-1.92,2.8-2.34,3.43c-0.39,0.55-0.18,0.86,0.23,1.2c1.8,1.5,4.18,3.14,5.81,3.97
                        c4.47,2.28,9.32,3.53,14.48,3.72c3.32,0.22,7.5-0.49,10.63-1.81C70.63,102.67,74.25,97.92,74.98,91.98z
                        M54.79,7.18c-10.59,0-19.22,9.98-19.62,22.47h39.25C74.01,17.16,65.38,7.18,54.79,7.18z
                        M94.99,122.88l-0.41,0l-80.82-0.01h0c-5.5-0.21-9.54-4.66-10.09-10.19l-0.05-1l-3.61-79.5v0
                        C0,32.12,0,32.06,0,32c0-1.28,1.03-2.33,2.3-2.35l0,0h25.48C28.41,13.15,40.26,0,54.79,0
                        s26.39,13.15,27.01,29.65h25.4h0.04c1.3,0,2.35,1.05,2.35,2.35c0,0.04,0,0.08,0,0.12v0l-3.96,79.81l-0.04,0.68
                        C105.12,118.21,100.59,122.73,94.99,122.88z" />
                                </svg>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Omset
                                    Shopee</span>
                                <span class="text-lg font-bold text-slate-800">Rp
                                    {{ number_format($shopeeTotal ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span
                                class="text-[11px] font-bold text-orange-600 bg-orange-50 px-3 py-1.5 rounded-xl border border-orange-100/60">
                                Share: {{ $shopeePercent ?? 0 }}%
                            </span>
                        </div>
                    </div>
                    <div class="mt-3 h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-orange-400 to-orange-500 rounded-full transition-all duration-1000"
                            style="width: {{ $shopeePercent ?? 0 }}%"></div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200/60 shadow-sm card-hover">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div
                                class="w-12 h-12 rounded-xl bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center shadow-lg shadow-slate-900/20">
                                <i class="fab fa-tiktok text-white text-xl"></i>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Omset
                                    TikTok</span>
                                <span class="text-lg font-bold text-slate-800">Rp
                                    {{ number_format($tiktokTotal ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span
                                class="text-[11px] font-bold text-slate-600 bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200/60">
                                Share: {{ $tiktokPercent ?? 0 }}%
                            </span>
                        </div>
                    </div>
                    <div class="mt-3 h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-slate-600 to-slate-800 rounded-full transition-all duration-1000"
                            style="width: {{ $tiktokPercent ?? 0 }}%"></div>
                    </div>
                </div>
            </div>

            <!-- CHARTS -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 animate-fade-in">
                <div class="bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm card-hover">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3
                                class="text-xs font-bold uppercase text-slate-400 tracking-wider flex items-center space-x-2">
                                <i class="fas fa-chart-area text-momiteal"></i>
                                <span>Perbandingan Omset</span>
                            </h3>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">Shopee vs TikTok - Performa Harian
                            </p>
                        </div>
                        <div class="flex items-center space-x-1 text-[9px]">
                            <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                            <span class="text-slate-400">Shopee</span>
                            <span class="w-2 h-2 rounded-full bg-slate-800 ml-2"></span>
                            <span class="text-slate-400">TikTok</span>
                        </div>
                    </div>
                    <div id="areaChart"></div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm card-hover">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3
                                class="text-xs font-bold uppercase text-slate-400 tracking-wider flex items-center space-x-2">
                                <i class="fas fa-chart-bar text-momiteal"></i>
                                <span>Top 5 Produk Terlaris</span>
                            </h3>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">Kuantitas produk paling diminati
                            </p>
                        </div>
                    </div>
                    <div id="columnBarChart"></div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200/60 shadow-sm card-hover lg:col-span-2">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3
                                class="text-xs font-bold uppercase text-slate-400 tracking-wider flex items-center space-x-2">
                                <i class="fas fa-chart-pie text-momiteal"></i>
                                <span>Pangsa Pasar Finansial</span>
                            </h3>
                            <p class="text-[11px] text-slate-400 mt-0.5 font-medium">Persentase kontribusi total omset
                                antar platform</p>
                        </div>
                    </div>
                    <div id="purePieChart" class="flex justify-center items-center pt-2"></div>
                </div>
            </div>

            <!-- Upload History Section -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden">
                <div
                    class="p-6 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                            <i class="fas fa-history text-blue-500 text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold uppercase text-slate-500 tracking-wider">Riwayat Upload File
                            </h3>
                            <p class="text-[10px] text-slate-400 font-medium">Daftar file yang pernah diupload</p>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr
                                class="bg-slate-50/80 text-slate-400 uppercase text-[9px] font-bold tracking-wider border-b border-slate-200/60">
                                <th class="py-3 px-4">Nama File</th>
                                <th class="py-3 px-4">Channel</th>
                                <th class="py-3 px-4 text-center">Total Data</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-center">Tanggal Upload</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($uploadHistory ?? [] as $upload)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-3 px-4 text-xs font-medium text-slate-700">
                                        <i class="fas fa-file-csv text-slate-400 mr-2"></i>
                                        {{ $upload->file_name }}
                                    </td>
                                    <td class="py-3 px-4 text-xs">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase {{ $upload->channel_type == 'shopee' ? 'bg-orange-50 text-orange-600 border border-orange-100' : 'bg-slate-100 text-slate-800' }}">
                                            {{ $upload->channel_type == 'shopee' ? '🛒 Shopee' : '🎵 TikTok' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-center text-xs font-medium text-slate-600">
                                        {{ $upload->success_rows }} / {{ $upload->total_rows }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold uppercase
                                {{ $upload->status == 'completed'
                                    ? 'bg-emerald-50 text-emerald-600'
                                    : ($upload->status == 'partial'
                                        ? 'bg-amber-50 text-amber-600'
                                        : ($upload->status == 'failed'
                                            ? 'bg-rose-50 text-rose-600'
                                            : ($upload->status == 'deleted'
                                                ? 'bg-red-50 text-red-500'
                                                : 'bg-blue-50 text-blue-600'))) }}">
                                            {{ $upload->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-center text-xs text-slate-500">
                                        {{ $upload->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if ($upload->status == 'completed' || $upload->status == 'partial')
                                            <form action="{{ route('delete.by.file') }}" method="POST"
                                                class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="file_hash"
                                                    value="{{ $upload->file_hash }}">
                                                <input type="hidden" name="file_name"
                                                    value="{{ $upload->file_name }}">
                                                <button type="button"
                                                    onclick="confirmDeleteFile('{{ $upload->file_name }}', '{{ $upload->file_hash }}')"
                                                    class="text-rose-500 hover:text-rose-700 text-xs font-bold transition-colors">
                                                    <i class="fas fa-trash-alt"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-slate-400 text-xs">
                                        <i class="fas fa-inbox text-2xl block mb-2 opacity-30"></i>
                                        Belum ada riwayat upload
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TRANSACTION HISTORY -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden animate-fade-in">
                <div
                    class="p-6 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 rounded-lg bg-momiteal/10 flex items-center justify-center">
                            <i class="fas fa-history text-momiteal text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold uppercase text-slate-500 tracking-wider">Histori Transaksi
                                Terbaru</h3>
                            <p class="text-[10px] text-slate-400 font-medium">Data real-time dari sistem</p>
                        </div>
                    </div>
                    <span
                        class="px-3 py-1.5 bg-white text-slate-500 rounded-lg text-[10px] font-bold border border-slate-200/60 shadow-sm flex items-center space-x-1.5">
                        <i class="fas fa-circle text-emerald-500 text-[6px]"></i>
                        <span>Live</span>
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[1000px]">
                        <thead>
                            <tr
                                class="bg-slate-50/80 text-slate-400 uppercase text-[9px] font-bold tracking-wider border-b border-slate-200/60">
                                <th class="py-4 px-6 w-44">Info Pesanan</th>
                                <th class="py-4 px-6">Nama Produk</th>
                                <th class="py-4 px-6 text-right">Harga / HPP</th>
                                <th class="py-4 px-6 text-center">Qty</th>
                                <th class="py-4 px-6 text-right">Diskon</th>
                                <th class="py-4 px-6 text-right">Total COGS</th>
                                <th class="py-4 px-6 text-right">Gross Revenue</th>
                                <th class="py-4 px-6 text-right bg-slate-50/80">Net Profit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs text-slate-600">
                            @forelse($recentSales as $sale)
                                <tr class="hover:bg-slate-50/60 transition-colors group">
                                    <td class="py-4 px-6">
                                        <div
                                            class="font-mono font-bold text-slate-900 mb-1 tracking-tight text-[11px]">
                                            {{ $sale->order_id }}
                                        </div>
                                        <span
                                            class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-md text-[9px] font-bold uppercase {{ optional($sale->channel)->name == 'Shopee' ? 'bg-orange-50 text-orange-600 border border-orange-100' : 'bg-slate-100 text-slate-800' }}">
                                            @if (optional($sale->channel)->name == 'Shopee')
                                                <i class="fas fa-store text-[8px]"></i>
                                            @else
                                                <i class="fab fa-tiktok text-[8px]"></i>
                                            @endif
                                            <span>{{ optional($sale->channel)->name ?? 'Unknown' }}</span>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 font-medium text-slate-700 truncate max-w-[200px]"
                                        title="{{ $sale->product_name }}">
                                        {{ $sale->product_name }}
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <div class="font-semibold text-slate-900">Rp
                                            {{ number_format($sale->price_per_item, 0, ',', '.') }}</div>
                                        <div class="text-[9px] text-slate-400 mt-0.5">COGS: Rp
                                            {{ number_format($sale->cogs_per_item, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="py-4 px-6 text-center font-bold text-slate-800">{{ $sale->quantity }}
                                    </td>
                                    <td class="py-4 px-6 text-right font-medium text-rose-500">
                                        {!! $sale->discount > 0
                                            ? '-Rp ' . number_format($sale->discount, 0, ',', '.')
                                            : '<span class="text-slate-300">-</span>' !!}
                                    </td>
                                    <td class="py-4 px-6 text-right font-medium text-slate-500">Rp
                                        {{ number_format($sale->total_cogs, 0, ',', '.') }}</td>
                                    <td class="py-4 px-6 text-right font-bold text-momiteal">Rp
                                        {{ number_format($sale->gross_revenue, 0, ',', '.') }}</td>
                                    <td
                                        class="py-4 px-6 text-right font-extrabold bg-slate-50/30 {{ $sale->profit >= 0 ? 'text-emerald-600' : 'text-rose-500' }}">
                                        Rp {{ number_format($sale->profit, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-20 text-center text-slate-400 font-medium">
                                        <div class="text-5xl mb-3 opacity-30">📦</div>
                                        <div class="text-sm">Data masih kosong</div>
                                        <p class="text-[10px] text-slate-400 mt-1">Silakan import berkas CSV di atas
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <span class="text-[10px] text-slate-400 font-medium">
                            <i class="fas fa-database mr-1.5"></i>
                            {{ $recentSales->total() }} records
                        </span>
                        {{ $recentSales->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // ================================================
        // FLATPICKR
        // ================================================
        flatpickr("#daterange", {
            mode: "range",
            dateFormat: "Y-m-d",
            showMonths: 2,
            animate: true,
        });

        // ================================================
        // DRAG & DROP + PREVIEW
        // ================================================
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('csvFile');
        const previewSection = document.getElementById('previewSection');
        const previewHeader = document.getElementById('previewHeader');
        const previewBody = document.getElementById('previewBody');
        const rowCount = document.getElementById('rowCount');
        const channelDetected = document.getElementById('channelDetected');
        const channelType = document.getElementById('channelType');
        const loadingIndicator = document.getElementById('loadingIndicator');
        const manualSwitchButtons = document.getElementById('manualSwitchButtons');

        // Click to open
        dropzone.addEventListener('click', () => fileInput.click());

        // Drag events
        ['dragover', 'dragenter'].forEach(event => {
            dropzone.addEventListener(event, (e) => {
                e.preventDefault();
                dropzone.classList.add('dropzone-highlight');
            });
        });

        ['dragleave', 'dragend'].forEach(event => {
            dropzone.addEventListener(event, (e) => {
                e.preventDefault();
                dropzone.classList.remove('dropzone-highlight');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('dropzone-highlight');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                handleFile(files[0]);
            }
        });

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleFile(e.target.files[0]);
            }
        });

        function handleFile(file) {
            if (!file.name.toLowerCase().endsWith('.csv')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format File Salah!',
                    text: 'Harap upload file CSV.',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'bg-rose-500 text-white px-6 py-2.5 rounded-xl font-bold text-xs'
                    },
                    buttonsStyling: false
                });
                return;
            }

            loadingIndicator.classList.remove('hidden');
            previewSection.classList.add('hidden');

            Papa.parse(file, {
                header: true,
                skipEmptyLines: true,
                complete: function(results) {
                    loadingIndicator.classList.add('hidden');

                    if (results.data.length === 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'File Kosong!',
                            text: 'CSV tidak memiliki data.',
                            customClass: {
                                popup: 'rounded-2xl',
                                confirmButton: 'bg-rose-500 text-white px-6 py-2.5 rounded-xl font-bold text-xs'
                            },
                            buttonsStyling: false
                        });
                        return;
                    }

                    const headers = Object.keys(results.data[0]);
                    const detectedChannel = detectChannel(headers, results.data);
                    channelType.value = detectedChannel;
                    displayPreview(results.data, detectedChannel);
                    previewSection.classList.remove('hidden');
                    manualSwitchButtons.classList.remove('hidden');

                    dropzone.querySelector('h4').textContent = `📄 ${file.name}`;
                    dropzone.querySelector('p').textContent = 'Klik untuk ganti file';
                },
                error: function() {
                    loadingIndicator.classList.add('hidden');
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Membaca File!',
                        text: 'Terjadi kesalahan saat membaca CSV.',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'bg-rose-500 text-white px-6 py-2.5 rounded-xl font-bold text-xs'
                        },
                        buttonsStyling: false
                    });
                }
            });
        }

        // ================================================
        // DETECT CHANNEL
        // ================================================
        function detectChannel(headers, data) {
            const headerStr = headers.join(' ').toLowerCase();

            const shopeeKeywords = [{
                    word: 'shopee',
                    weight: 10
                },
                {
                    word: 'shp',
                    weight: 8
                },
                {
                    word: 'pesanan',
                    weight: 3
                },
                {
                    word: 'sku',
                    weight: 2
                },
                {
                    word: 'diskon',
                    weight: 2
                },
                {
                    word: 'harga',
                    weight: 2
                },
                {
                    word: 'nama produk',
                    weight: 3
                },
                {
                    word: 'qty',
                    weight: 2
                },
                {
                    word: 'total harga',
                    weight: 3
                },
                {
                    word: 'status pesanan',
                    weight: 2
                }
            ];

            const tiktokKeywords = [{
                    word: 'tiktok',
                    weight: 10
                },
                {
                    word: 'ttk',
                    weight: 8
                },
                {
                    word: 'tik',
                    weight: 8
                },
                {
                    word: 'order',
                    weight: 3
                },
                {
                    word: 'skuid',
                    weight: 2
                },
                {
                    word: 'discount',
                    weight: 2
                },
                {
                    word: 'price',
                    weight: 2
                },
                {
                    word: 'product name',
                    weight: 3
                },
                {
                    word: 'quantity',
                    weight: 2
                },
                {
                    word: 'total price',
                    weight: 3
                },
                {
                    word: 'order status',
                    weight: 2
                }
            ];

            let shopeeScore = 0;
            let tiktokScore = 0;

            shopeeKeywords.forEach(k => {
                if (headerStr.includes(k.word)) shopeeScore += k.weight;
            });

            tiktokKeywords.forEach(k => {
                if (headerStr.includes(k.word)) tiktokScore += k.weight;
            });

            if (data && data.length > 0) {
                const firstRow = data[0];
                const rowStr = Object.values(firstRow).join(' ').toLowerCase();

                if (rowStr.includes('shopee')) shopeeScore += 15;
                if (rowStr.includes('shp')) shopeeScore += 12;
                if (rowStr.includes('tiktok')) tiktokScore += 15;
                if (rowStr.includes('ttk')) tiktokScore += 12;
                if (rowStr.includes('tik')) tiktokScore += 12;

                if (firstRow.order_id) {
                    const orderId = String(firstRow.order_id).toLowerCase();
                    if (orderId.includes('shopee')) shopeeScore += 15;
                    if (orderId.includes('shp')) shopeeScore += 12;
                    if (orderId.includes('tiktok')) tiktokScore += 15;
                    if (orderId.includes('ttk')) tiktokScore += 12;
                    if (orderId.includes('tik')) tiktokScore += 12;
                }
            }

            console.log('📊 Channel Detection Results:');
            console.log('Shopee Score:', shopeeScore);
            console.log('TikTok Score:', tiktokScore);

            if (shopeeScore > tiktokScore && shopeeScore > 0) {
                return 'shopee';
            } else if (tiktokScore > shopeeScore && tiktokScore > 0) {
                return 'tiktok';
            }

            if (headerStr.includes('shopee') || headerStr.includes('shp')) return 'shopee';
            if (headerStr.includes('tiktok') || headerStr.includes('ttk') || headerStr.includes('tik')) return 'tiktok';

            return 'unknown';
        }

        // ================================================
        // DISPLAY PREVIEW
        // ================================================
        function displayPreview(data, channel) {
            previewHeader.innerHTML = '';
            previewBody.innerHTML = '';

            const headers = Object.keys(data[0]);
            const headerRow = document.createElement('tr');
            headers.forEach(header => {
                const th = document.createElement('th');
                th.className =
                    'px-4 py-2.5 font-bold text-slate-600 border-r border-slate-200 last:border-r-0 text-[10px] uppercase tracking-wider';
                th.textContent = header;
                headerRow.appendChild(th);
            });
            previewHeader.appendChild(headerRow);

            const maxRows = Math.min(data.length, 10);
            for (let i = 0; i < maxRows; i++) {
                const row = document.createElement('tr');
                row.className = 'hover:bg-slate-50/60 transition-colors';
                headers.forEach(header => {
                    const td = document.createElement('td');
                    td.className =
                        'px-4 py-2.5 text-slate-700 border-r border-slate-100 last:border-r-0 max-w-[200px] truncate text-[11px]';
                    td.textContent = data[i][header] || '-';
                    row.appendChild(td);
                });
                previewBody.appendChild(row);
            }

            rowCount.textContent =
                `Total: ${data.length} baris${data.length > 10 ? ` (menampilkan 10 dari ${data.length})` : ''}`;

            const channelDisplay = {
                'shopee': {
                    text: '🛒 Shopee',
                    class: 'bg-orange-50 text-orange-600 border border-orange-200'
                },
                'tiktok': {
                    text: '🎵 TikTok',
                    class: 'bg-slate-100 text-slate-800 border border-slate-200'
                },
                'unknown': {
                    text: '❓ Tidak Terdeteksi',
                    class: 'bg-amber-50 text-amber-600 border border-amber-200'
                }
            };

            const info = channelDisplay[channel] || channelDisplay.unknown;
            channelDetected.textContent = info.text;
            channelDetected.className = `text-xs font-bold px-3 py-1 rounded-full ${info.class}`;
        }

        // ================================================
        // MANUAL CHANNEL OVERRIDE
        // ================================================
        function setChannel(channel) {
            if (channel === 'shopee' || channel === 'tiktok') {
                channelType.value = channel;

                const channelDisplay = {
                    'shopee': {
                        text: '🛒 Shopee (Manual)',
                        class: 'bg-orange-50 text-orange-600 border border-orange-200'
                    },
                    'tiktok': {
                        text: '🎵 TikTok (Manual)',
                        class: 'bg-slate-100 text-slate-800 border border-slate-200'
                    }
                };

                const info = channelDisplay[channel];
                channelDetected.textContent = info.text;
                channelDetected.className = `text-xs font-bold px-3 py-1 rounded-full ${info.class}`;

                Swal.fire({
                    icon: 'success',
                    title: 'Channel Diubah!',
                    text: `Channel berhasil diubah ke ${channel === 'shopee' ? 'Shopee' : 'TikTok'}`,
                    timer: 1500,
                    showConfirmButton: false,
                    customClass: {
                        popup: 'rounded-2xl'
                    }
                });
            }
        }

        // ================================================
        // CANCEL UPLOAD
        // ================================================
        function cancelUpload() {
            previewSection.classList.add('hidden');
            manualSwitchButtons.classList.add('hidden');
            fileInput.value = '';
            channelType.value = '';
            dropzone.querySelector('h4').textContent = 'Drag & Drop CSV Disini';
            dropzone.querySelector('p').textContent = 'atau klik untuk memilih file';
            previewHeader.innerHTML = '';
            previewBody.innerHTML = '';
            rowCount.textContent = '';
            channelDetected.textContent = '';
        }

        // ================================================
        // FORM SUBMIT - DIPERBAIKI DENGAN PREVENT DEFAULT
        // ================================================
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            // CEK! Prevent default dulu
            e.preventDefault();
            e.stopPropagation();

            const channel = channelType.value;
            const fileInput = document.getElementById('csvFile');
            const rowCountText = document.getElementById('rowCount').textContent;

            console.log('=== FORM SUBMIT ===');
            console.log('Channel:', channel);
            console.log('File:', fileInput.files[0] ? fileInput.files[0].name : 'No file');

            // Validasi channel
            if (!channel || channel === 'unknown') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Channel Tidak Terdeteksi!',
                    html: 'Sistem tidak dapat mendeteksi channel dari file CSV.<br>Silakan pilih channel secara manual dengan tombol di atas.',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'bg-amber-500 text-white px-6 py-2.5 rounded-xl font-bold text-xs'
                    },
                    buttonsStyling: false
                });
                return false;
            }

            // Validasi file
            if (!fileInput.files || fileInput.files.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak Ada File!',
                    text: 'Silakan pilih file CSV terlebih dahulu.',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'bg-amber-500 text-white px-6 py-2.5 rounded-xl font-bold text-xs'
                    },
                    buttonsStyling: false
                });
                return false;
            }

            // Tampilkan konfirmasi
            Swal.fire({
                title: 'Konfirmasi Upload',
                html: `
                    <div class="text-left space-y-3">
                        <div class="bg-slate-50 p-3 rounded-xl text-xs">
                            <div class="flex justify-between py-1">
                                <span class="text-slate-500">File:</span>
                                <span class="font-medium text-slate-700">${fileInput.files[0].name}</span>
                            </div>
                            <div class="flex justify-between py-1 border-t border-slate-100">
                                <span class="text-slate-500">Channel:</span>
                                <span class="font-bold ${channel === 'shopee' ? 'text-orange-600' : 'text-slate-700'}">
                                    ${channel === 'shopee' ? '🛒 Shopee' : '🎵 TikTok'}
                                </span>
                            </div>
                            <div class="flex justify-between py-1 border-t border-slate-100">
                                <span class="text-slate-500">Jumlah Data:</span>
                                <span class="font-medium text-slate-700">${rowCountText || 'Belum diketahui'}</span>
                            </div>
                        </div>
                        <p class="text-xs text-amber-600">
                            <i class="fas fa-exclamation-triangle"></i> Pastikan channel sudah benar!
                        </p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#00a28e',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: '✅ Ya, Upload!',
                cancelButtonText: '❌ Batal',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl px-5 py-2.5 font-bold text-sm',
                    cancelButton: 'rounded-xl px-5 py-2.5 font-bold text-sm'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan loading
                    Swal.fire({
                        title: '📤 Mengupload Data...',
                        text: 'Mohon tunggu sebentar, data sedang diproses',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Submit form
                    document.getElementById('uploadForm').submit();
                }
            });

            return false;
        });

        // ================================================
        // CONFIRM DESTROY
        // ================================================
        function confirmDestroy() {
            Swal.fire({
                title: 'Yakin reset semua data?',
                text: "Data penjualan akan dihapus permanen dari sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d53c82',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Bersihkan!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl px-5 py-2.5 font-bold text-sm',
                    cancelButton: 'rounded-xl px-5 py-2.5 font-bold text-sm'
                }
            }).then((result) => {
                if (result.isConfirmed) document.getElementById('formDestroy').submit();
            });
        }

        // ================================================
        // CONFIRM DELETE FILE
        // ================================================
        function confirmDeleteFile(fileName, fileHash) {
            Swal.fire({
                title: 'Hapus Data dari File?',
                html: `
                    <div class="text-left space-y-2">
                        <p class="text-sm">Anda akan menghapus semua data yang berasal dari file:</p>
                        <div class="bg-slate-50 p-3 rounded-xl text-xs font-mono">
                            📄 ${fileName}
                        </div>
                        <p class="text-xs text-rose-600 mt-2">
                            <i class="fas fa-exclamation-triangle"></i> Data akan dihapus permanen!
                        </p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d53c82',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl px-5 py-2.5 font-bold text-sm',
                    cancelButton: 'rounded-xl px-5 py-2.5 font-bold text-sm'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route('delete.by.file') }}';
                    form.innerHTML = `
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="file_hash" value="${fileHash}">
                        <input type="hidden" name="file_name" value="${fileName}">
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // ================================================
        // SWEET ALERT NOTIFICATIONS - DIPERBAIKI
        // ================================================
        @if (session()->has('success') || session()->has('error') || session()->has('warning') || session()->has('info'))
            document.addEventListener('DOMContentLoaded', function() {
                @if (session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: '✅ Berhasil!',
                        text: '{!! addslashes(session('success')) !!}',
                        timer: 4000,
                        timerProgressBar: true,
                        confirmButtonColor: '#00a28e',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'bg-momiteal text-white px-6 py-2.5 rounded-xl font-bold text-xs'
                        },
                        buttonsStyling: false
                    });
                @endif

                @if (session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: '❌ Gagal!',
                        text: '{!! addslashes(session('error')) !!}',
                        timer: 5000,
                        timerProgressBar: true,
                        confirmButtonColor: '#d53c82',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'bg-rose-500 text-white px-6 py-2.5 rounded-xl font-bold text-xs'
                        },
                        buttonsStyling: false
                    });
                @endif

                @if (session('warning'))
                    Swal.fire({
                        icon: 'warning',
                        title: '⚠️ Perhatian!',
                        text: '{!! addslashes(session('warning')) !!}',
                        timer: 5000,
                        timerProgressBar: true,
                        confirmButtonColor: '#f59e0b',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'bg-amber-500 text-white px-6 py-2.5 rounded-xl font-bold text-xs'
                        },
                        buttonsStyling: false
                    });
                @endif

                @if (session('info'))
                    Swal.fire({
                        icon: 'info',
                        title: 'ℹ️ Informasi',
                        text: '{!! addslashes(session('info')) !!}',
                        timer: 3000,
                        timerProgressBar: true,
                        confirmButtonColor: '#3b82f6',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'bg-blue-500 text-white px-6 py-2.5 rounded-xl font-bold text-xs'
                        },
                        buttonsStyling: false
                    });
                @endif
            });
        @endif

        // ================================================
        // APEX CHARTS
        // ================================================
        const datesLabels = {!! $chartLabels ?? '[]' !!};
        const shopeeRevenueData = {!! $chartShopeeRevenue ?? '[]' !!};
        const tiktokRevenueData = {!! $chartTiktokRevenue ?? '[]' !!};

        // Area Chart
        if (datesLabels.length > 0) {
            new ApexCharts(document.querySelector("#areaChart"), {
                series: [{
                    name: 'Omset Shopee',
                    data: shopeeRevenueData
                }, {
                    name: 'Omset TikTok',
                    data: tiktokRevenueData
                }],
                chart: {
                    type: 'area',
                    height: 320,
                    toolbar: {
                        show: false
                    },
                    fontFamily: 'Inter, sans-serif'
                },
                colors: ['#f97316', '#0f172a'],
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.35,
                        opacityTo: 0.08,
                        stops: [0, 90, 100]
                    }
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    position: 'top',
                    fontSize: '11px',
                    fontFamily: 'Inter, sans-serif'
                },
                markers: {
                    size: 4,
                    strokeColors: '#fff',
                    strokeWidth: 2
                },
                xaxis: {
                    categories: datesLabels,
                    labels: {
                        style: {
                            fontSize: '10px',
                            fontWeight: 500
                        }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: value => "Rp " + Math.floor(value).toLocaleString('id-ID')
                    }
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    y: {
                        formatter: value => "Rp " + value.toLocaleString('id-ID')
                    }
                },
                grid: {
                    borderColor: '#f1f5f9',
                    strokeDashArray: 4
                }
            }).render();
        }

        // Column Chart
        let productSalesData = {!! $productSales ?? '[]' !!};
        let productNamesData = {!! $productNames ?? '[]' !!};

        if (productSalesData.length > 0) {
            new ApexCharts(document.querySelector("#columnBarChart"), {
                series: [{
                    name: 'Total Terjual',
                    data: productSalesData
                }],
                chart: {
                    type: 'bar',
                    height: 300,
                    toolbar: {
                        show: false
                    },
                    fontFamily: 'Inter, sans-serif'
                },
                colors: ['#00a28e'],
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '45%',
                        distributed: true
                    }
                },
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: productNamesData,
                    labels: {
                        style: {
                            fontSize: '10px',
                            fontWeight: 600
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            fontSize: '10px'
                        }
                    }
                },
                grid: {
                    borderColor: '#f1f5f9'
                },
                legend: {
                    show: false
                }
            }).render();
        } else {
            document.querySelector("#columnBarChart").innerHTML =
                '<div class="text-xs text-slate-400 py-24 text-center"><i class="fas fa-box-open text-3xl block mb-2 opacity-30"></i>Data produk kosong.</div>';
        }

        // Pie Chart
        let shpShare = parseFloat("{{ $shopeePercent ?? 0 }}");
        let tktShare = parseFloat("{{ $tiktokPercent ?? 0 }}");

        if (shpShare > 0 || tktShare > 0) {
            new ApexCharts(document.querySelector("#purePieChart"), {
                series: [shpShare, tktShare],
                chart: {
                    type: 'pie',
                    height: 280,
                    fontFamily: 'Inter, sans-serif'
                },
                labels: ['Shopee', 'TikTok'],
                colors: ['#f97316', '#0f172a'],
                legend: {
                    position: 'bottom',
                    fontSize: '12px',
                    fontFamily: 'Inter, sans-serif'
                },
                stroke: {
                    width: 0
                },
                dataLabels: {
                    style: {
                        fontSize: '11px',
                        fontWeight: 600
                    }
                },
                tooltip: {
                    y: {
                        formatter: val => val + "% Pangsa Pasar"
                    }
                }
            }).render();
        } else {
            document.querySelector("#purePieChart").innerHTML =
                '<div class="text-xs text-slate-400 py-24 text-center"><i class="fas fa-chart-pie text-3xl block mb-2 opacity-30"></i>Belum ada data distribusi pasar.</div>';
        }
    </script>

</body>

</html>
