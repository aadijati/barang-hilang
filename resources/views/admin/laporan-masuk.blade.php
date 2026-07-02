@extends('layouts.admin')
@section('title', 'Laporan Masuk')

@section('content')

<div class="mb-6">
  <h1 class="text-2xl font-bold text-gray-800">Laporan Masuk</h1>
  <p class="text-gray-400 text-sm mt-1">Kelola semua laporan barang dari pelapor</p>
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

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 border-b border-gray-100">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">No</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Kode</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Jenis Laporan</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Jenis Pelapor</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">NIM</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Barang</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Lokasi</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">No Telepon</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Deskripsi</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
          <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-50">
        @forelse($laporan as $i => $item)
        <tr class="hover:bg-gray-50 transition-colors">
          <td class="px-4 py-3 text-gray-400">{{ $laporan->firstItem() + $i }}</td>
          <td class="px-4 py-3 font-mono text-xs font-semibold whitespace-nowrap
            {{ $item->jenis_laporan === 'Hilang' ? 'text-red-500' : 'text-blue-600' }}">
            {{ $item->kode_barang }}
          </td>
          <td class="px-4 py-3">
            @if($item->jenis_laporan === 'Ditemukan')
              <span class="bg-blue-50 text-blue-600 text-xs font-semibold px-2.5 py-1 rounded-full">Ditemukan</span>
            @else
              <span class="bg-red-50 text-red-500 text-xs font-semibold px-2.5 py-1 rounded-full">Hilang</span>
            @endif
          </td>
          <td class="px-4 py-3 font-medium text-gray-700 whitespace-nowrap">{{ $item->user->nama }}</td>
          <td class="px-4 py-3 text-gray-500 text-xs">{{ $item->user->jenis_pengguna }}</td>
          <td class="px-4 py-3 text-gray-500 font-mono text-xs">{{ $item->user->nim ?? '-' }}</td>
          <td class="px-4 py-3 text-gray-700">{{ $item->nama_barang }}</td>
          <td class="px-4 py-3 text-gray-500 text-xs max-w-28 truncate" title="{{ $item->lokasi_kejadian }}">{{ $item->lokasi_kejadian }}</td>
          <td class="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">{{ \Carbon\Carbon::parse($item->tanggal_kejadian)->format('d/m/Y') }}</td>
          <td class="px-4 py-3 text-gray-500 text-xs">{{ $item->no_hp ?? '-' }}</td>
          <td class="px-4 py-3 text-gray-400 text-xs max-w-28 truncate" title="{{ $item->deskripsi }}">{{ $item->deskripsi ?? '-' }}</td>
          <td class="px-4 py-3">
            @php
              $statusColor = [
                'Hilang'      => 'bg-red-50 text-red-500',
                'Ditemukan'   => 'bg-blue-50 text-blue-600',
                'Dicocokkan'  => 'bg-yellow-50 text-yellow-600',
                'Selesai'     => 'bg-green-50 text-green-600',
              ][$item->status] ?? 'bg-gray-100 text-gray-500';
            @endphp
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full whitespace-nowrap {{ $statusColor }}">
              {{ $item->status }}
            </span>
          </td>

          <td class="px-4 py-3">
            <div class="flex items-center gap-2">

              {{-- Ubah Status --}}
              @if($item->status !== 'Selesai' && $item->status !== 'Dicocokkan')
              <form method="POST" action="{{ route('admin.laporan.update-status', $item->id) }}">
                @csrf
                @method('PATCH')
                <select name="status" onchange="this.form.submit()"
                  class="text-xs border border-gray-200 rounded-lg px-2 py-1.5 text-gray-600 bg-white focus:outline-none focus:border-blue-400 cursor-pointer">
                  <option value="Hilang"    {{ $item->status === 'Hilang'    ? 'selected' : '' }}>Hilang</option>
                  <option value="Ditemukan" {{ $item->status === 'Ditemukan' ? 'selected' : '' }}>Ditemukan</option>
                  <option value="Selesai"   {{ $item->status === 'Selesai'   ? 'selected' : '' }}>Selesai</option>
                </select>
              </form>
              @elseif($item->status === 'Dicocokkan')
                <span class="text-xs text-yellow-600 font-semibold whitespace-nowrap">Dicocokkan 🔗</span>
              @else
                <span class="text-xs text-green-600 font-semibold whitespace-nowrap">Selesai ✓</span>
              @endif

              {{-- Tombol Edit --}}
              <button onclick="openEditModal(
                {{ $item->id }},
                '{{ $item->jenis_laporan }}',
                '{{ $item->user->jenis_pengguna }}',
                '{{ addslashes($item->user->nama) }}',
                '{{ $item->user->nim ?? '' }}',
                '{{ addslashes($item->nama_barang) }}',
                '{{ $item->tanggal_kejadian->format('Y-m-d') }}',
                '{{ addslashes($item->lokasi_kejadian) }}',
                '{{ $item->no_hp ?? '' }}',
                '{{ addslashes($item->deskripsi ?? '') }}')"
                class="p-1.5 rounded-lg bg-yellow-50 hover:bg-yellow-100 text-yellow-600 transition-all">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
              </button>

              {{-- Tombol Delete --}}
              <form method="POST" action="{{ route('admin.laporan.destroy', $item->id) }}"
                onsubmit="return confirm('Yakin hapus laporan {{ $item->kode_barang }}? Data tidak bisa dikembalikan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="p-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-500 transition-all">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                  </svg>
                </button>
              </form>

            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="13" class="px-6 py-10 text-center text-gray-400 text-sm">Belum ada laporan masuk</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($laporan->hasPages())
  <div class="px-6 py-4 border-t border-gray-100">{{ $laporan->links() }}</div>
  @endif
</div>

{{-- MODAL EDIT --}}
<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
  <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg mx-4 overflow-hidden">
    <div class="bg-gradient-to-r from-yellow-400 to-orange-400 px-6 py-4">
      <h2 class="text-white font-bold text-lg">Edit Laporan</h2>
      <p class="text-yellow-50 text-xs mt-0.5">Perbaiki data laporan yang salah</p>
    </div>
    <form id="editForm" method="POST" class="px-6 py-5 space-y-3 max-h-[70vh] overflow-y-auto">
      @csrf
      @method('PUT')
      <div class="grid grid-cols-2 gap-3">

        <div class="col-span-2">
          <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Laporan</label>
          <select name="jenis_laporan" id="edit_jenis"
            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-yellow-400 bg-white">
            <option value="Hilang">Hilang</option>
            <option value="Ditemukan">Ditemukan</option>
          </select>
        </div>

        <div class="col-span-2">
          <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Pelapor</label>
          <select name="jenis_pengguna" id="edit_jenis_pengguna"
            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-yellow-400 bg-white">
            <option value="Mahasiswa">Mahasiswa</option>
            <option value="Dosen">Dosen</option>
            <option value="Staff">Staff</option>
            <option value="OB">OB</option>
            <option value="Satpam">Satpam</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-600 mb-1">Nama</label>
          <input type="text" name="nama" id="edit_nama" required
            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-yellow-400"/>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-600 mb-1">NIM</label>
          <input type="text" name="nim" id="edit_nim"
            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-yellow-400"/>
        </div>

        <div class="col-span-2">
          <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Barang</label>
          <input type="text" name="nama_barang" id="edit_nama_barang" required
            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-yellow-400"/>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Kejadian</label>
          <input type="date" name="tanggal_kejadian" id="edit_tanggal" required
            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-yellow-400"/>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-600 mb-1">Lokasi Kejadian</label>
          <input type="text" name="lokasi_kejadian" id="edit_lokasi" required
            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-yellow-400"/>
        </div>

        <div class="col-span-2">
          <label class="block text-xs font-semibold text-gray-600 mb-1">No Telepon</label>
          <input type="text" name="no_hp" id="edit_no_hp"
            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-yellow-400"/>
        </div>

        <div class="col-span-2">
          <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi</label>
          <textarea name="deskripsi" id="edit_deskripsi" rows="2"
            class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-yellow-400 resize-none"></textarea>
        </div>

      </div>
      <div class="flex gap-2 pt-2">
        <button type="button" onclick="closeEditModal()"
          class="flex-1 py-2.5 rounded-xl border border-gray-200 text-sm font-semibold text-gray-500 hover:bg-gray-50 transition-all">
          Batal
        </button>
        <button type="submit"
          class="flex-1 py-2.5 rounded-xl bg-yellow-400 hover:bg-yellow-500 text-white text-sm font-semibold transition-all">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openEditModal(id, jenis, jenisPengguna, nama, nim, namaBarang, tanggal, lokasi, noHp, deskripsi) {
  document.getElementById('editForm').action = '/admin/laporan/' + id;
  document.getElementById('edit_jenis').value          = jenis;
  document.getElementById('edit_jenis_pengguna').value = jenisPengguna;
  document.getElementById('edit_nama').value           = nama;
  document.getElementById('edit_nim').value            = nim;
  document.getElementById('edit_nama_barang').value    = namaBarang;
  document.getElementById('edit_tanggal').value        = tanggal;
  document.getElementById('edit_lokasi').value         = lokasi;
  document.getElementById('edit_no_hp').value          = noHp;
  document.getElementById('edit_deskripsi').value      = deskripsi;
  const modal = document.getElementById('editModal');
  modal.classList.remove('hidden');
  modal.classList.add('flex');
}
function closeEditModal() {
  const modal = document.getElementById('editModal');
  modal.classList.add('hidden');
  modal.classList.remove('flex');
}
document.getElementById('editModal').addEventListener('click', function(e) {
  if (e.target === this) closeEditModal();
});
</script>

@endsection