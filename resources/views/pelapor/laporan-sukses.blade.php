<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Laporan Terkirim — Barang Hilang Kampus</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .bounce { animation: bounceIn 0.6s ease forwards; }
    @keyframes bounceIn {
      0%   { opacity: 0; transform: scale(0.5); }
      70%  { transform: scale(1.1); }
      100% { opacity: 1; transform: scale(1); }
    }
  </style>
  
</head>
<body class="min-h-screen bg-gray-50 flex flex-col">

  <header class="bg-white border-b border-gray-100 px-6 py-4 shadow-sm">
    <div class="flex items-center justify-between">

      {{-- Kiri: Logo + Nama Web --}}
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center">
          <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
          </svg>
        </div>
        <div>
          <p class="font-bold text-gray-800 text-sm leading-tight">Barang Hilang Kampus</p>
          <p class="text-xs text-gray-400">Sistem Laporan Barang</p>
        </div>
      </div>

      {{-- Kanan: Tombol Reset --}}
      <a href="{{ route('pelapor.laporan.create') }}"
   class="flex items-center gap-2 text-sm text-gray-500 hover:text-red-500 font-medium border border-gray-200 hover:border-red-300 hover:bg-red-50 px-4 py-2 rounded-xl transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Reset Form
      </a>

    </div>
  </header>

  <div class="flex-1 flex items-center justify-center px-4">
    <div class="text-center max-w-md">

      {{-- Ikon centang --}}
      <div class="bounce w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
        </svg>
      </div>

      <h1 class="text-2xl font-bold text-gray-800 mb-2">Laporan Berhasil Dikirim!</h1>
      <p class="text-gray-500 text-sm leading-relaxed mb-6">
        Laporan kamu sudah diterima dan akan segera diproses oleh admin.<br/>
        Terima kasih telah melapor.
      </p>

      <div class="bg-yellow-50 border border-yellow-200 rounded-2xl px-6 py-4 mb-6">
    <p class="text-yellow-700 text-sm font-medium">
        Demi keamanan, Anda akan logout otomatis dalam
        <span id="countdown" class="font-bold">15</span>
        detik.
    </p>
</div>

      <a href="{{ route('pelapor.laporan.create') }}"
   class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-xl text-sm transition-all duration-200">
    Buat Laporan Lagi
</a>
    </div>
  </div>

<form id="logoutForm"
      action="{{ route('pelapor.logout') }}"
      method="POST"
      style="display:none;">
    @csrf
</form>

  <script>

let s = 15;

const el = document.getElementById('countdown');

const timer = setInterval(function () {

    s--;

    el.textContent = s;

    if (s <= 0) {

        clearInterval(timer);

        document.getElementById('logoutForm').submit();

    }

}, 1000);

</script>

</body>
</html>