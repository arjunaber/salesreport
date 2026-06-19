<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Momiasi | Portal Analis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        momiteal: '#00a28e',
                        momipink: '#d53c82',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-[#f8f9fc] min-h-screen flex items-center justify-center p-4">

    <div class="fixed top-0 left-0 w-full h-full overflow-hidden z-0">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-momiteal/10 rounded-full blur-[100px]"></div>
        <div class="absolute top-[20%] -right-[10%] w-[30%] h-[30%] bg-momipink/10 rounded-full blur-[100px]"></div>
    </div>

    <div
        class="bg-white p-10 rounded-3xl shadow-[0_20px_50px_rgba(0,0,0,0.05)] w-full max-w-sm z-10 border border-slate-100">
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="Momiasi" class="h-16 object-contain"
                    onerror="this.outerHTML='<div class=\'w-16 h-16 bg-momiteal flex items-center justify-center rounded-2xl text-white font-black text-xl shadow-lg shadow-momiteal/20\'>M</div>'">
            </div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Selamat Datang</h1>
            <p class="text-slate-400 text-sm mt-1 font-medium">Masuk ke Portal Analis Momiasi</p>
        </div>

        @if ($errors->any())
            <div
                class="bg-rose-50 border border-rose-100 text-rose-600 text-xs p-3 rounded-xl mb-6 text-center font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Email
                    Address</label>
                <input type="email" name="email" required placeholder="admin@momiasi.com"
                    class="w-full bg-slate-50 border-2 border-slate-100 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:border-momiteal focus:bg-white transition-all text-sm font-medium">
            </div>
            <div>
                <label
                    class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                    class="w-full bg-slate-50 border-2 border-slate-100 rounded-xl px-4 py-3 text-slate-700 focus:outline-none focus:border-momiteal focus:bg-white transition-all text-sm font-medium">
            </div>

            <button type="submit"
                class="w-full bg-momiteal hover:bg-[#008c7a] text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-momiteal/20 hover:shadow-momiteal/40 transition-all text-sm tracking-wide active:scale-[0.98]">
                Sign In
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-[10px] text-slate-300 font-bold uppercase tracking-widest">Sistem internal momiasi © 2026</p>
        </div>
    </div>
</body>

</html>
