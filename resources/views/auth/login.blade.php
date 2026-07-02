<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login Admin — Barang Hilang Kampus</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    .login-card { animation: slideUp 0.5s ease forwards; }
    @keyframes slideUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    input:focus { outline: none; }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50 flex items-center justify-center p-4">

<div class="login-card w-full max-w-4xl bg-white rounded-3xl shadow-xl overflow-hidden flex">

  {{-- LEFT PANEL --}}
  <div class="hidden md:flex w-1/2 bg-gradient-to-br from-blue-600 to-indigo-700 flex-col items-center justify-center p-12 text-white relative overflow-hidden">
    {{-- Decorative circles --}}
    <div class="absolute -top-16 -left-16 w-64 h-64 bg-white/10 rounded-full"></div>
    <div class="absolute -bottom-16 -right-16 w-72 h-72 bg-white/10 rounded-full"></div>

    <div class="relative z-10 text-center">
      <div class="w-20 h-20 bg-white/20 rounded-3xl flex items-center justify-center mx-auto mb-6 backdrop-blur">
        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
        </svg>
      </div>
      <h1 class="text-2xl font-bold mb-2">Sistem Barang Hilang</h1>
      <p class="text-blue-100 text-sm leading-relaxed">Platform pengelolaan laporan<br/>barang hilang & temuan kampus</p>

      <div class="mt-10 grid grid-cols-2 gap-3 text-left">
        <div class="bg-white/10 rounded-2xl p-4 backdrop-blur">
          <p class="text-2xl font-bold">100%</p>
          <p class="text-xs text-blue-100 mt-1">Terkelola</p>
        </div>
        <div class="bg-white/10 rounded-2xl p-4 backdrop-blur">
          <p class="text-2xl font-bold">Aman</p>
          <p class="text-xs text-blue-100 mt-1">& Terpercaya</p>
        </div>
      </div>
    </div>
  </div>

  {{-- RIGHT PANEL — FORM --}}
  <div class="w-full md:w-1/2 flex flex-col justify-center p-10">
    <div class="mb-8">
      <h2 class="text-2xl font-bold text-gray-800">Selamat Datang 👋</h2>
      <p class="text-gray-400 text-sm mt-1">Masuk sebagai admin untuk melanjutkan</p>
    </div>

    @if(session('error'))
      <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3 rounded-xl">
        {{ session('error') }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-4">
      @csrf

      {{-- ID Admin --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">ID Admin</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
          </div>
          <input type="text" name="id_admin" value="{{ old('id_admin') }}" required
            placeholder="Masukkan ID Admin"
            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm
                   focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all
                   @error('id_admin') border-red-400 @enderror"/>
        </div>
        @error('id_admin')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      {{-- Kata Sandi --}}
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kata Sandi</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
          </div>
          <input type="password" name="password" required
            placeholder="Masukkan Kata Sandi"
            class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm
                   focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all
                   @error('password') border-red-400 @enderror"/>
        </div>
        @error('password')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>

      {{-- Submit --}}
      <button type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl
               transition-all duration-200 hover:shadow-lg hover:shadow-blue-200 mt-2 text-sm">
        Masuk
      </button>
    </form>
  </div>

</div>

</body>
</html>