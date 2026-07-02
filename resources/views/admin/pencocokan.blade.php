@extends('layouts.admin')
@section('title', 'Pencocokan Barang')

@section('content')

<div class="mb-6">
  <h1 class="text-2xl font-bold text-gray-800">Pencocokan Barang</h1>
  <p class="text-gray-400 text-sm mt-1">Cocokkan laporan kehilangan dengan laporan penemuan barang</p>
</div>

@if(session('success'))
  <div class="mb-4 bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-xl">
    ✓ {{ session('success') }}
  </div>
@endif

@if(session('error'))
  <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3 rounded-xl">
    {{ session('error') }}
  </div>
@endif

{{-- FORM PENCOCOKAN (hidden, disubmit via JS) --}}
<form id="formCocok" method="POST" action="{{ route('admin.pencocokan.store') }}">
  @csrf
  <input type="hidden" name="laporan_hilang_id" id="input_hilang_id"/>
  <input type="hidden" name="laporan_ditemukan_id" id="input_ditemukan_id"/>
</form>

{{-- 2 TABEL ATAS --}}
<div class="grid grid-cols-2 gap-4 mb-4">

  {{-- KIRI: DAFTAR LAPORAN KEHILANGAN --}}
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100">
      <h2 class="font-bold text-gray-800 flex items-center gap-2">
        <span class="w-2.5 h-2.5 bg-red-500 rounded-full"></span>
        Daftar Laporan Kehilangan
      </h2>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-400 uppercase">No</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-400 uppercase">Nama Barang</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-400 uppercase">Pelapor</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-400 uppercase">Tanggal</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-400 uppercase">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @forelse($laporanHilang as $i => $item)
          <tr class="hover:bg-red-50/50 transition-colors cursor-pointer" id="row-hilang-{{ $item->id }}">
            <td class="px-4 py-2.5 text-gray-400 text-xs">{{ $i + 1 }}</td>
            <td class="px-4 py-2.5 font-medium text-gray-700 text-xs">{{ $item->nama_barang }}</td>
            <td class="px-4 py-2.5 text-gray-500 text-xs">{{ $item->user->nama }}</td>
            <td class="px-4 py-2.5 text-gray-400 text-xs whitespace-nowrap">{{ $item->tanggal_kejadian->format('d/m/Y') }}</td>
            <td class="px-4 py-2.5">
              <button onclick="pilihHilang({{ $item->id }})"
                id="btn-hilang-{{ $item->id }}"
                class="text-xs font-bold text-red-500 hover:text-red-700 border border-red-200 hover:border-red-400 hover:bg-red-50 px-3 py-1 rounded-lg transition-all">
                PILIH
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="px-4 py-6 text-center text-gray-400 text-xs">Tidak ada laporan kehilangan</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- KANAN: DAFTAR LAPORAN PENEMUAN --}}
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100">
      <h2 class="font-bold text-gray-800 flex items-center gap-2">
        <span class="w-2.5 h-2.5 bg-blue-500 rounded-full"></span>
        Laporan Penemuan
      </h2>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-400 uppercase">No</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-400 uppercase">Nama Barang</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-400 uppercase">Pelapor</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-400 uppercase">Tanggal</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-400 uppercase">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          @forelse($laporanDitemukan as $i => $item)
          <tr class="hover:bg-blue-50/50 transition-colors cursor-pointer" id="row-ditemukan-{{ $item->id }}">
            <td class="px-4 py-2.5 text-gray-400 text-xs">{{ $i + 1 }}</td>
            <td class="px-4 py-2.5 font-medium text-gray-700 text-xs">{{ $item->nama_barang }}</td>
            <td class="px-4 py-2.5 text-gray-500 text-xs">{{ $item->user->nama }}</td>
            <td class="px-4 py-2.5 text-gray-400 text-xs whitespace-nowrap">{{ $item->tanggal_kejadian->format('d/m/Y') }}</td>
            <td class="px-4 py-2.5">
              <button onclick="pilihDitemukan({{ $item->id }})"
                id="btn-ditemukan-{{ $item->id }}"
                class="text-xs font-bold text-blue-500 hover:text-blue-700 border border-blue-200 hover:border-blue-400 hover:bg-blue-50 px-3 py-1 rounded-lg transition-all">
                COCOKKAN
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="px-4 py-6 text-center text-gray-400 text-xs">Tidak ada laporan penemuan</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

{{-- 2 DETAIL BAWAH --}}
<div class="grid grid-cols-2 gap-4">

  {{-- DETAIL LAPORAN KEHILANGAN --}}
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-100 bg-red-50">
      <h3 class="font-bold text-red-600 text-sm">Detail Laporan Kehilangan</h3>
    </div>
    <div class="px-5 py-4 space-y-2.5 text-sm" id="detail-hilang">
      <div class="text-gray-400 text-xs text-center py-4">Pilih laporan kehilangan terlebih dahulu</div>
    </div>
  </div>

  {{-- DETAIL LAPORAN PENEMUAN --}}
  <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-100 bg-blue-50">
      <h3 class="font-bold text-blue-600 text-sm">Detail Laporan Penemuan</h3>
    </div>
    <div class="px-5 py-4 space-y-2.5 text-sm" id="detail-ditemukan">
      <div class="text-gray-400 text-xs text-center py-4">Pilih laporan penemuan terlebih dahulu</div>
    </div>
  </div>

</div>

{{-- TOMBOL KONFIRMASI COCOK --}}
<div id="section-cocok" class="hidden mt-4 space-y-3">

  {{-- Warning kemiripan nama barang --}}
  <div id="warning-barang" class="hidden"></div>

  <div class="bg-gradient-to-r from-green-500 to-teal-500 rounded-2xl p-5 flex items-center justify-between">
    <div class="text-white">
      <p class="font-bold">Kedua laporan ini cocok?</p>
      <p class="text-green-100 text-sm mt-0.5">Status kedua laporan akan berubah menjadi <strong>Dicocokkan</strong></p>
    </div>
    <div class="flex gap-3">
      <button onclick="resetPilihan()"
        class="bg-white/20 hover:bg-white/30 text-white font-semibold px-4 py-2 rounded-xl text-sm transition-all">
        Reset
      </button>
      <button onclick="konfirmasiCocok()" id="btn-konfirmasi-cocok"
        class="bg-white text-green-600 font-bold px-6 py-2 rounded-xl text-sm hover:shadow-lg transition-all">
        ✓ Cocokkan Sekarang
      </button>
    </div>
  </div>
</div>


{{-- TABEL BARANG SUDAH DICOCOKKAN --}}
<div class="mt-6 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
  <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
    <h2 class="font-bold text-gray-800 flex items-center gap-2">
      <span class="w-2.5 h-2.5 bg-yellow-500 rounded-full"></span>
      Barang Sudah Dicocokkan
    </h2>
    <span class="text-xs text-gray-400">{{ $barangDicocokkan->count() }} barang menunggu diserahkan</span>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 border-b border-gray-100">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">No</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Kode Hilang</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Pelapor Kehilangan</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Kode Temuan</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Pelapor Temuan</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Barang</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Tgl Dicocokkan</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-50">
        @forelse($barangDicocokkan as $i => $item)
        <tr class="hover:bg-gray-50 transition-colors">
          <td class="px-4 py-3 text-gray-400 text-xs">{{ $i + 1 }}</td>
          <td class="px-4 py-3 font-mono text-xs text-red-500 font-semibold">{{ $item->laporanHilang->kode_barang }}</td>
          <td class="px-4 py-3 text-xs text-gray-700">
            {{ $item->laporanHilang->user->nama }}
            @if($item->laporanHilang->no_hp)
              <br><span class="text-gray-400">{{ $item->laporanHilang->no_hp }}</span>
            @endif
          </td>
          <td class="px-4 py-3 font-mono text-xs text-blue-600 font-semibold">{{ $item->laporanDitemukan->kode_barang }}</td>
          <td class="px-4 py-3 text-xs text-gray-700">{{ $item->laporanDitemukan->user->nama }}</td>
          <td class="px-4 py-3 text-xs font-medium text-gray-800">{{ $item->laporanHilang->nama_barang }}</td>
          <td class="px-4 py-3 text-xs text-gray-400 whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_cocok)->format('d/m/Y') }}</td>
          <td class="px-4 py-3">
            <span class="bg-yellow-50 text-yellow-600 text-xs font-semibold px-2.5 py-1 rounded-full">Dicocokkan</span>
          </td>
          <td class="px-4 py-3">
            <div class="flex items-center gap-2">
              {{-- Serahkan Barang → ubah status jadi Selesai --}}
              <form method="POST" action="{{ route('admin.pencocokan.serahkan', $item->id) }}"
                onsubmit="return confirm('Konfirmasi penyerahan barang {{ $item->laporanHilang->nama_barang }} kepada {{ $item->laporanHilang->user->nama }}?')">
                @csrf
                @method('PATCH')
                <button type="submit"
                  class="bg-green-500 hover:bg-green-600 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all whitespace-nowrap">
                  Serahkan Barang
                </button>
              </form>
              {{-- Batalkan Pencocokan --}}
              <form method="POST" action="{{ route('admin.pencocokan.destroy', $item->id) }}"
                onsubmit="return confirm('Batalkan pencocokan ini? Kedua laporan akan kembali ke status semula.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                  class="p-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-500 transition-all" title="Batalkan Pencocokan">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"/>
                  </svg>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="9" class="px-4 py-8 text-center text-gray-400 text-sm">Belum ada barang yang berhasil dicocokkan</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>


<script>
let selectedHilangId    = null;
let selectedDitemukanId = null;
let namaBarangHilang    = null;
let namaBarangDitemukan = null;

// Hitung persentase kemiripan 2 string (Levenshtein-based)
function hitungKemiripan(a, b) {
  a = a.toLowerCase().trim();
  b = b.toLowerCase().trim();
  if (a === b) return 100;

  const longer  = a.length > b.length ? a : b;
  const shorter = a.length > b.length ? b : a;
  if (longer.length === 0) return 100;

  const editDistance = levenshtein(longer, shorter);
  return Math.round(((longer.length - editDistance) / longer.length) * 100);
}

function levenshtein(a, b) {
  const matrix = [];
  for (let i = 0; i <= b.length; i++) matrix[i] = [i];
  for (let j = 0; j <= a.length; j++) matrix[0][j] = j;
  for (let i = 1; i <= b.length; i++) {
    for (let j = 1; j <= a.length; j++) {
      if (b.charAt(i - 1) === a.charAt(j - 1)) {
        matrix[i][j] = matrix[i - 1][j - 1];
      } else {
        matrix[i][j] = Math.min(
          matrix[i - 1][j - 1] + 1,
          matrix[i][j - 1] + 1,
          matrix[i - 1][j] + 1
        );
      }
    }
  }
  return matrix[b.length][a.length];
}

function cekKemiripanBarang() {
  const warningBox = document.getElementById('warning-barang');
  const btnCocok    = document.getElementById('btn-konfirmasi-cocok');

  if (!namaBarangHilang || !namaBarangDitemukan) {
    warningBox.classList.add('hidden');
    return;
  }

  const persen = hitungKemiripan(namaBarangHilang, namaBarangDitemukan);

  if (persen < 40) {
    // Nama barang jelas berbeda — blokir tombol cocok
    warningBox.innerHTML = `
      <div class="bg-red-50 border border-red-300 rounded-xl px-4 py-3 flex items-start gap-3">
        <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <div>
          <p class="text-red-700 text-sm font-bold">Nama barang berbeda jauh!</p>
          <p class="text-red-600 text-xs mt-0.5">"${namaBarangHilang}" vs "${namaBarangDitemukan}" — kemiripan hanya ${persen}%. Kemungkinan besar ini bukan barang yang sama.</p>
        </div>
      </div>`;
    warningBox.classList.remove('hidden');
    btnCocok.disabled = true;
    btnCocok.classList.add('opacity-40', 'cursor-not-allowed');
    btnCocok.classList.remove('hover:shadow-lg');
  } else if (persen < 70) {
    // Mirip tapi tidak yakin — peringatan kuning, tetap bisa cocok
    warningBox.innerHTML = `
      <div class="bg-yellow-50 border border-yellow-300 rounded-xl px-4 py-3 flex items-start gap-3">
        <svg class="w-5 h-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <div>
          <p class="text-yellow-700 text-sm font-bold">Nama barang agak berbeda</p>
          <p class="text-yellow-600 text-xs mt-0.5">"${namaBarangHilang}" vs "${namaBarangDitemukan}" — kemiripan ${persen}%. Pastikan ini barang yang sama sebelum mencocokkan.</p>
        </div>
      </div>`;
    warningBox.classList.remove('hidden');
    btnCocok.disabled = false;
    btnCocok.classList.remove('opacity-40', 'cursor-not-allowed');
    btnCocok.classList.add('hover:shadow-lg');
  } else {
    // Nama barang cocok — sembunyikan peringatan
    warningBox.classList.add('hidden');
    btnCocok.disabled = false;
    btnCocok.classList.remove('opacity-40', 'cursor-not-allowed');
    btnCocok.classList.add('hover:shadow-lg');
  }
}

function renderDetail(containerId, data) {
  const rows = [
    ['Kode Barang',   data.kode_barang],
    ['Jenis Pelapor', data.jenis_pengguna],
    ['Nama',          data.nama],
    ['Nama Barang',   data.nama_barang],
    ['Lokasi',        data.lokasi_kejadian],
    ['Tanggal',       data.tanggal_kejadian],
    ['Deskripsi',     data.deskripsi],
    ['No Telepon',    data.no_hp],
    ['Status',        data.status],
  ];

  document.getElementById(containerId).innerHTML = rows.map(([label, val]) => `
    <div class="flex gap-2">
      <span class="text-gray-400 text-xs w-28 flex-shrink-0">${label}</span>
      <span class="text-gray-400 text-xs">:</span>
      <span class="text-gray-700 text-xs font-medium">${val ?? '-'}</span>
    </div>
  `).join('');
}

function pilihHilang(id) {
  // Reset highlight sebelumnya
  document.querySelectorAll('[id^="row-hilang-"]').forEach(r => r.classList.remove('bg-red-100'));
  document.querySelectorAll('[id^="btn-hilang-"]').forEach(b => {
    b.classList.remove('bg-red-500', 'text-white', 'border-red-500');
    b.textContent = 'PILIH';
  });

  selectedHilangId = id;
  document.getElementById('input_hilang_id').value = id;
  document.getElementById('row-hilang-' + id).classList.add('bg-red-100');
  const btn = document.getElementById('btn-hilang-' + id);
  btn.classList.add('bg-red-500', 'text-white', 'border-red-500');
  btn.textContent = '✓ DIPILIH';

  // Fetch detail via AJAX
  fetch(`/admin/pencocokan/detail/${id}`)
    .then(r => r.json())
    .then(data => {
      renderDetail('detail-hilang', data);
      namaBarangHilang = data.nama_barang;
      cekKemiripanBarang();
    })
    .catch(() => {
      document.getElementById('detail-hilang').innerHTML =
        '<div class="text-red-400 text-xs text-center py-4">Gagal memuat detail</div>';
    });

  // Tampilkan tombol cocok jika keduanya sudah dipilih
  if (selectedDitemukanId) {
    document.getElementById('section-cocok').classList.remove('hidden');
  }

  // Auto saran: cari laporan temuan yang mirip
  fetch(`/admin/pencocokan/saran/${id}`)
    .then(r => r.json())
    .then(saran => {
      if (saran.length > 0) {
        // Highlight baris yang disarankan sistem
        saran.forEach(s => {
          const row = document.getElementById('row-ditemukan-' + s.id);
          if (row) row.style.background = 'rgba(59,130,246,0.08)';
        });
      }
    });
}

function pilihDitemukan(id) {
  // Reset highlight sebelumnya
  document.querySelectorAll('[id^="row-ditemukan-"]').forEach(r => {
    r.classList.remove('bg-blue-100');
    r.style.background = '';
  });
  document.querySelectorAll('[id^="btn-ditemukan-"]').forEach(b => {
    b.classList.remove('bg-blue-500', 'text-white', 'border-blue-500');
    b.textContent = 'COCOKKAN';
  });

  selectedDitemukanId = id;
  document.getElementById('input_ditemukan_id').value = id;
  document.getElementById('row-ditemukan-' + id).classList.add('bg-blue-100');
  const btn = document.getElementById('btn-ditemukan-' + id);
  btn.classList.add('bg-blue-500', 'text-white', 'border-blue-500');
  btn.textContent = '✓ DIPILIH';

  // Fetch detail via AJAX
  fetch(`/admin/pencocokan/detail/${id}`)
    .then(r => r.json())
    .then(data => {
      renderDetail('detail-ditemukan', data);
      namaBarangDitemukan = data.nama_barang;
      cekKemiripanBarang();
    })
    .catch(() => {
      document.getElementById('detail-ditemukan').innerHTML =
        '<div class="text-blue-400 text-xs text-center py-4">Gagal memuat detail</div>';
    });

  // Tampilkan tombol cocok jika keduanya sudah dipilih
  if (selectedHilangId) {
    document.getElementById('section-cocok').classList.remove('hidden');
  }
}

function konfirmasiCocok() {
  if (!selectedHilangId || !selectedDitemukanId) {
    alert('Pilih laporan kehilangan dan laporan penemuan terlebih dahulu!');
    return;
  }

  const persen = hitungKemiripan(namaBarangHilang, namaBarangDitemukan);
  if (persen < 40) {
    alert('Tidak bisa mencocokkan! Nama barang "' + namaBarangHilang + '" dan "' + namaBarangDitemukan + '" terlalu berbeda (kemiripan hanya ' + persen + '%).');
    return;
  }

  if (confirm('Yakin ingin mencocokkan kedua laporan ini?')) {
    document.getElementById('formCocok').submit();
  }
}

function resetPilihan() {
  selectedHilangId    = null;
  selectedDitemukanId = null;
  namaBarangHilang     = null;
  namaBarangDitemukan  = null;
  document.getElementById('warning-barang').classList.add('hidden');
  document.getElementById('input_hilang_id').value    = '';
  document.getElementById('input_ditemukan_id').value = '';

  document.querySelectorAll('[id^="row-hilang-"]').forEach(r => r.classList.remove('bg-red-100'));
  document.querySelectorAll('[id^="btn-hilang-"]').forEach(b => {
    b.classList.remove('bg-red-500', 'text-white', 'border-red-500');
    b.textContent = 'PILIH';
  });
  document.querySelectorAll('[id^="row-ditemukan-"]').forEach(r => {
    r.classList.remove('bg-blue-100');
    r.style.background = '';
  });
  document.querySelectorAll('[id^="btn-ditemukan-"]').forEach(b => {
    b.classList.remove('bg-blue-500', 'text-white', 'border-blue-500');
    b.textContent = 'COCOKKAN';
  });

  document.getElementById('detail-hilang').innerHTML    =
    '<div class="text-gray-400 text-xs text-center py-4">Pilih laporan kehilangan terlebih dahulu</div>';
  document.getElementById('detail-ditemukan').innerHTML =
    '<div class="text-gray-400 text-xs text-center py-4">Pilih laporan penemuan terlebih dahulu</div>';
  document.getElementById('section-cocok').classList.add('hidden');
}
</script>

@endsection