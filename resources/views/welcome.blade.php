<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Monitoring Percetakan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="max-w-md w-full bg-white p-8 rounded-xl shadow-md text-center border border-gray-100">
        <div class="mb-4 inline-flex p-3 bg-blue-50 text-blue-600 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Sistem Monitoring Percetakan</h1>
        <p class="text-gray-500 mt-2 text-sm">Pemantauan proses produksi dan manajemen logistik pengiriman spanduk/baliho secara real-time.</p>
        
        <div class="mt-8 space-y-3">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="block w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium shadow transition">
                        Masuk ke Dashboard Pemantauan
                    </a>
                @else
                    <a href="{{ route('login') }}" class="block w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium shadow transition">
                        Log In (Masuk Sistem)
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="block w-full py-2.5 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition">
                            Register (Daftar Akun Baru)
                        </a>
                    @endif
                @endauth
            @endif
        </div>

        <div class="mt-8 text-xs text-gray-400">
            Lab Multimedia Universitas &copy; 2026
        </div>
    </div>

</body>
</html>