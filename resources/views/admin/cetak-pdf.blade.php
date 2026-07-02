<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <title>Bukti Serah Terima — {{ $item->laporan->kode_barang }}</title>
  <style>
    * { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
    body { padding: 40px; color: #1a1a1a; font-size: 13px; }

    .header { text-align: center; border-bottom: 2px solid #1d4ed8; padding-bottom: 16px; margin-bottom: 24px; }
    .header h1 { font-size: 18px; font-weight: 700; color: #1d4ed8; letter-spacing: 1px; }
    .header p { font-size: 12px; color: #6b7280; margin-top: 4px; }

    .kode-box { text-align: center; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 14px; margin-bottom: 24px; }
    .kode-box small { font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; }
    .kode-box span { display: block; font-size: 26px; font-weight: 800; color: #1d4ed8; letter-spacing: 3px; margin-top: 4px; }

    .section { margin-bottom: 20px; }
    .section-title { font-size: 10px; font-weight: 700; text-transform: uppercase; color: #6b7280; letter-spacing: 1px; border-bottom: 1px solid #e5e7eb; padding-bottom: 6px; margin-bottom: 10px; }

    .row { display: flex; margin-bottom: 6px; }
    .label { width: 160px; color: #6b7280; flex-shrink: 0; font-size: 12px; }
    .colon { width: 16px; color: #6b7280; flex-shrink: 0; }
    .value { font-weight: 600; color: #111827; font-size: 12px; }

    .badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
    .badge-red   { background: #fef2f2; color: #dc2626; }
    .badge-blue  { background: #eff6ff; color: #1d4ed8; }
    .badge-green { background: #f0fdf4; color: #16a34a; }

    .footer { margin-top: 48px; display: flex; justify-content: flex-end; }
    .ttd { text-align: center; width: 200px; }
    .ttd .garis { border-top: 1px solid #374151; margin-top: 64px; padding-top: 6px; }
    .ttd p { font-size: 12px; color: #374151; font-weight: 600; }
    .ttd small { font-size: 11px; color: #6b7280; }

    .no-print { text-align: center; margin-top: 32px; }
    .btn-print {
      background: #1d4ed8; color: white; border: none;
      padding: 12px 32px; border-radius: 8px;
      font-size: 13px; font-weight: 600; cursor: pointer;
      display: inline-flex; align-items: center; gap-8px;
    }
    .btn-print:hover { background: #1e40af; }

    @media print {
      .no-print { display: none; }
      body { padding: 20px; }
    }
  </style>
</head>
<body>

  {{-- HEADER --}}
  <div class="header">
    <h1>BUKTI SERAH TERIMA BARANG</h1>
    <p>Sistem Laporan Barang Hilang — Kampus</p>
  </div>

  {{-- KODE BARANG --}}
  <div class="kode-box">
    <small>Kode Barang</small>
    <span>{{ $item->laporan->kode_barang }}</span>
  </div>

  {{-- DATA BARANG --}}
  <div class="section">
    <div class="section-title">Data Barang</div>
    <div class="row">
      <span class="label">Jenis Laporan</span>
      <span class="colon">:</span>
      <span class="value">
        @if($item->laporan->jenis_laporan === 'Hilang')
          <span class="badge badge-red">Barang Hilang</span>
        @else
          <span class="badge badge-blue">Barang Ditemukan</span>
        @endif
      </span>
    </div>
    <div class="row">
      <span class="label">Nama Barang</span>
      <span class="colon">:</span>
      <span class="value">{{ $item->laporan->nama_barang }}</span>
    </div>
    <div class="row">
      <span class="label">Tanggal Kejadian</span>
      <span class="colon">:</span>
      <span class="value">
        {{ \Carbon\Carbon::parse($item->laporan->tanggal_kejadian)->locale('id')->translatedFormat('d F Y') }}
      </span>
    </div>
    <div class="row">
      <span class="label">Lokasi Kejadian</span>
      <span class="colon">:</span>
      <span class="value">{{ $item->laporan->lokasi_kejadian }}</span>
    </div>
    <div class="row">
      <span class="label">Deskripsi</span>
      <span class="colon">:</span>
      <span class="value">{{ $item->laporan->deskripsi ?? '-' }}</span>
    </div>
    <div class="row">
      <span class="label">Status</span>
      <span class="colon">:</span>
      <span class="value"><span class="badge badge-green">Selesai</span></span>
    </div>
  </div>

  {{-- DATA PELAPOR --}}
  <div class="section">
    <div class="section-title">Data Pelapor</div>
    <div class="row">
      <span class="label">Jenis Pelapor</span>
      <span class="colon">:</span>
      <span class="value">{{ $item->laporan->user->jenis_pengguna }}</span>
    </div>
    <div class="row">
      <span class="label">Nama Pelapor</span>
      <span class="colon">:</span>
      <span class="value">{{ $item->laporan->user->nama }}</span>
    </div>
    @if($item->laporan->user->nim)
    <div class="row">
      <span class="label">NIM</span>
      <span class="colon">:</span>
      <span class="value">{{ $item->laporan->user->nim }}</span>
    </div>
    @endif
    @if($item->laporan->no_hp)
    <div class="row">
      <span class="label">No Telepon</span>
      <span class="colon">:</span>
      <span class="value">{{ $item->laporan->no_hp }}</span>
    </div>
    @endif
  </div>

  {{-- DATA PENGAMBILAN --}}
  <div class="section">
    <div class="section-title">Data Pengambilan</div>
    <div class="row">
      <span class="label">Nama Pengambil</span>
      <span class="colon">:</span>
      <span class="value">{{ $item->nama_pengambil }}</span>
    </div>
    @if($item->nim_pengambil)
    <div class="row">
      <span class="label">NIM Pengambil</span>
      <span class="colon">:</span>
      <span class="value">{{ $item->nim_pengambil }}</span>
    </div>
    @endif
    <div class="row">
      <span class="label">Tanggal Pengambilan</span>
      <span class="colon">:</span>
      <span class="value">
        {{ \Carbon\Carbon::parse($item->tanggal_pengambilan)->locale('id')->translatedFormat('d F Y') }}
      </span>
    </div>
    <div class="row">
      <span class="label">Keterangan</span>
      <span class="colon">:</span>
      <span class="value">{{ $item->keterangan ?? '-' }}</span>
    </div>
    <div class="row">
      <span class="label">Diproses oleh</span>
      <span class="colon">:</span>
      <span class="value">{{ $item->admin->nama_lengkap ?? 'Administrator' }}</span>
    </div>
  </div>

  {{-- TANDA TANGAN --}}
  <div class="footer">
    <div class="ttd">
      <small>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y') }}</small>
      <p>Admin</p>
      <div class="garis">
        <p>{{ $item->admin->nama_lengkap ?? 'Administrator' }}</p>
        <small>Administrator</small>
      </div>
    </div>
  </div>

  {{-- TOMBOL CETAK --}}
  <div class="no-print">
    <button class="btn-print" onclick="window.print()">
      🖨️ Cetak / Simpan PDF
    </button>
  </div>

</body>
</html>