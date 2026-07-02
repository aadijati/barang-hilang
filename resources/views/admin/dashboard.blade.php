@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

<div class="mb-8">
  <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
  <p class="text-gray-400 text-sm mt-1">Selamat datang, {{ Auth::guard('admin')->user()->nama_lengkap ?? 'Admin' }} 👋</p>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">

  {{-- Total Laporan --}}
  <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:-translate-y-1 transition-transform duration-200">
    <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center mb-3">
      <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
      </svg>
    </div>
    <p class="text-3xl font-bold text-gray-800">{{ $totalBarang }}</p>
    <p class="text-xs text-gray-400 mt-1 font-medium">Total Laporan</p>
  </div>

  {{-- Barang Hilang --}}
  <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:-translate-y-1 transition-transform duration-200">
    <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center mb-3">
      <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
      </svg>
    </div>
    <p class="text-3xl font-bold text-red-500">{{ $barangHilang }}</p>
    <p class="text-xs text-gray-400 mt-1 font-medium">Barang Hilang</p>
  </div>

  {{-- Barang Ditemukan --}}
  <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:-translate-y-1 transition-transform duration-200">
    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-3">
      <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
      </svg>
    </div>
    <p class="text-3xl font-bold text-blue-500">{{ $barangDitemukan }}</p>
    <p class="text-xs text-gray-400 mt-1 font-medium">Barang Ditemukan</p>
  </div>

  {{-- Dicocokkan --}}
  <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:-translate-y-1 transition-transform duration-200">
    <div class="w-10 h-10 bg-yellow-50 rounded-xl flex items-center justify-center mb-3">
      <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
      </svg>
    </div>
    <p class="text-3xl font-bold text-yellow-500">{{ $barangBelumDiambil }}</p>
    <p class="text-xs text-gray-400 mt-1 font-medium">Dicocokkan</p>
  </div>

  {{-- Selesai --}}
  <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm hover:-translate-y-1 transition-transform duration-200">
    <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center mb-3">
      <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
    </div>
    <p class="text-3xl font-bold text-green-500">{{ $barangSelesai }}</p>
    <p class="text-xs text-gray-400 mt-1 font-medium">Barang Selesai</p>
  </div>

</div>

{{-- LAPORAN TERBARU --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
  <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
    <h2 class="font-bold text-gray-800">Laporan Terbaru</h2>
    <a href="{{ route('admin.laporan.index') }}" class="text-blue-500 text-sm font-medium hover:underline">Lihat Semua →</a>
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Kode</th>
          <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Pelapor</th>
          <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Jenis Pelapor</th>
          <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Barang</th>
          <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Jenis</th>
          <th class="px-6 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-50">
        @forelse($laporanTerbaru as $laporan)
        <tr class="hover:bg-gray-50 transition-colors">
          <td class="px-6 py-3 font-mono text-xs font-semibold
            {{ $laporan->jenis_laporan === 'Hilang' ? 'text-red-500' : 'text-blue-600' }}">
            {{ $laporan->kode_barang }}
          </td>
          <td class="px-6 py-3 text-gray-700 font-medium">{{ $laporan->user->nama }}</td>
          <td class="px-6 py-3 text-gray-500 text-xs">{{ $laporan->user->jenis_pengguna }}</td>
          <td class="px-6 py-3 text-gray-600">{{ $laporan->nama_barang }}</td>
          <td class="px-6 py-3">
            @if($laporan->jenis_laporan === 'Hilang')
              <span class="bg-red-50 text-red-500 text-xs font-semibold px-2.5 py-1 rounded-full">Hilang</span>
            @else
              <span class="bg-blue-50 text-blue-600 text-xs font-semibold px-2.5 py-1 rounded-full">Ditemukan</span>
            @endif
          </td>
          <td class="px-6 py-3">
            @php
              $statusColor = [
                'Hilang'     => 'bg-red-50 text-red-500',
                'Ditemukan'  => 'bg-blue-50 text-blue-600',
                'Dicocokkan' => 'bg-yellow-50 text-yellow-600',
                'Selesai'    => 'bg-green-50 text-green-600',
              ][$laporan->status] ?? 'bg-gray-100 text-gray-500';
            @endphp
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $statusColor }}">
              {{ $laporan->status }}
            </span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="px-6 py-8 text-center text-gray-400 text-sm">Belum ada laporan masuk</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection