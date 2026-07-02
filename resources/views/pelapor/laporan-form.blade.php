<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Form Laporan Barang — Lost & Found Kampus</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
  <style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }
    input:focus, select:focus, textarea:focus { outline: none; }
    .form-card { animation: slideUp 0.4s ease forwards; }
    @keyframes slideUp {
      from { opacity: 0; transform: translateY(16px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="min-h-screen bg-gray-50">

  {{-- NAVBAR --}}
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
          <p class="font-bold text-gray-800 text-sm leading-tight">
    Lost & Found Kampus
</p>
          <p class="text-xs text-gray-400">Sistem Laporan Barang</p>
        </div>
      </div>

      {{-- Kanan: Tombol Reset (hanya refresh halaman) --}}
      <button onclick="window.location.href='{{ route('pelapor.laporan.create') }}'"
        class="flex items-center gap-2 text-sm text-gray-500 hover:text-red-500 font-medium border border-gray-200 hover:border-red-300 hover:bg-red-50 px-4 py-2 rounded-xl transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Reset Form
      </button>

    </div>
  </header>

  <div class="max-w-xl mx-auto py-10 px-4">
    <div class="form-card bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">

      <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6">
        <h1 class="text-xl font-bold text-white">
    Form Laporan Barang
</h1>
        <p class="text-blue-100 text-sm mt-1">Isi form berikut dengan lengkap dan benar</p>
      </div>

      <form method="POST" action="{{ route('pelapor.laporan.store') }}" class="px-8 py-6 space-y-4">
        @csrf

        @if($errors->any())
          <div class="bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3 rounded-xl">
            <ul class="list-disc list-inside space-y-0.5">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        {{-- Jenis Laporan --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5">Jenis Laporan <span class="text-red-500">*</span></label>
          <select
              id="jenis_laporan"
              name="jenis_laporan"
              required
            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all bg-white @error('jenis_laporan') border-red-400 @enderror">
            <option value="" disabled selected>-- Pilih Jenis Laporan --</option>
            <option value="Hilang">Kehilangan Barang</option>
            <option value="Ditemukan">Menemukan Barang</option>
          </select>
          @error('jenis_laporan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

{{-- Data Pelapor --}}
<div class="bg-gray-50 border border-gray-200 rounded-xl p-4 space-y-3">

    <h3 class="text-sm font-semibold text-gray-700">
        Data Pelapor
    </h3>

    {{-- Nama --}}
    <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">
            Nama
        </label>

        <input
            type="text"
            value="{{ Auth::guard('user')->user()->nama }}"
            readonly
            class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm cursor-not-allowed">
    </div>

    {{-- Jenis Pengguna --}}
    <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">
            Jenis Pengguna
        </label>

        <input
            type="text"
            value="{{ Auth::guard('user')->user()->jenis_pengguna }}"
            readonly
            class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm cursor-not-allowed">
    </div>

    {{-- NIM (hanya mahasiswa) --}}
    @if(Auth::guard('user')->user()->jenis_pengguna == 'Mahasiswa')
    <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">
            NIM
        </label>

        <input
            type="text"
            value="{{ Auth::guard('user')->user()->nim }}"
            readonly
            class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm cursor-not-allowed">
    </div>
    @endif

</div>


<div id="teleponField">
    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
        Nomor Telepon <span class="text-red-500">*</span>
    </label>

    <input
    type="text"
    name="no_hp"
    value="{{ old('no_hp') }}"
    placeholder="08xxxxxxxxxx"
    class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm
    focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all">
</div>

        {{-- Nama Barang --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Barang <span class="text-red-500">*</span></label>
          <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" required placeholder="Masukkan nama barang"
            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all @error('nama_barang') border-red-400 @enderror"/>
          @error('nama_barang')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Tanggal Ditemukan --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal <span class="text-red-500">*</span></label>
          <input type="date" name="tanggal_kejadian" value="{{ old('tanggal_kejadian') }}" required
            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all @error('tanggal_kejadian') border-red-400 @enderror"/>
          @error('tanggal_kejadian')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Lokasi Ditemukan --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5">Lokasi  <span class="text-red-500">*</span></label>
          <input type="text" name="lokasi_kejadian" value="{{ old('lokasi_ditemukan') }}" required placeholder="Contoh: Gedung A Lantai 2, Kantin, Perpustakaan"
            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all @error('lokasi_ditemukan') border-red-400 @enderror"/>
          @error('lokasi_kejadian')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Deskripsi --}}
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-1.5">Deskripsi</label>
          <textarea name="deskripsi" rows="3" placeholder="Ciri-ciri barang, kondisi, dll (opsional)"
            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition-all resize-none">{{ old('deskripsi') }}</textarea>
        </div>

        <button type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl text-sm transition-all duration-200 hover:shadow-lg hover:shadow-blue-200 mt-2">
          Kirim Laporan
        </button>

      </form>
    </div>
  </div>

<script>

window.addEventListener("DOMContentLoaded", function () {

    const jenisLaporan = document.getElementById('jenis_laporan');

    const teleponField = document.getElementById('teleponField');
    const teleponInput = document.querySelector('input[name="no_hp"]');

    function toggleForm(){

        if(jenisLaporan.value === "Hilang"){
            teleponField.style.display = "block";
            teleponInput.required = true;
        }else{
            teleponField.style.display = "none";
            teleponInput.required = false;
        }

    }

    toggleForm();

    jenisLaporan.addEventListener("change", toggleForm);

});

</script>
</body>
</html>