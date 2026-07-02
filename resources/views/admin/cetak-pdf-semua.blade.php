<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <title>Laporan Barang Selesai</title>
  <style>
    * { font-family: 'Segoe UI', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
    body { padding: 32px; color: #1a1a1a; font-size: 12px; }
    .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 14px; margin-bottom: 20px; }
    .header h1 { font-size: 16px; font-weight: 700; }
    .header p { font-size: 11px; color: #666; margin-top: 3px; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    th { background: #000; color: white; padding: 8px 10px; text-align: left; font-size: 11px; font-weight: 600; }
    td { padding: 7px 10px; border-bottom: 1px solid #ccc; }
    tr:nth-child(even) td { background: #f5f5f5; }
    .kode { font-family: monospace; font-weight: 700; }
    .footer { margin-top: 24px; font-size: 11px; color: #666; text-align: right; }
    @media print {
      .no-print { display: none; }
    }
  </style>
</head>
<body>

  <div class="header">
    <h1>LAPORAN BARANG SELESAI</h1>
    <p>Sistem Lost & Found Kampus • Dicetak: {{ now()->format('d F Y, H:i') }}</p>
  </div>

  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Jenis</th>
        <th>Jenis Pelapor</th>
        <th>Nama Pelapor</th>
        <th>NIM</th>
        <th>Nama Barang</th>
        <th>Lokasi</th>
        <th>Tanggal</th>
        <th>Tanggal Ambil</th>
        <th>Admin</th>
      </tr>
    </thead>
    <tbody>
@forelse($items as $i => $item)
<tr>
    <td>{{ $i + 1 }}</td>

    <td class="kode">{{ $item->laporan->kode_barang }}</td>

    <td>{{ $item->laporan->jenis_laporan }}</td>

    <td>{{ $item->laporan->user->jenis_pengguna }}</td>

    <td>{{ $item->laporan->user->nama }}</td>

    <td>{{ $item->laporan->user->nim ?? '-' }}</td>

    <td>{{ $item->laporan->nama_barang }}</td>

    <td>{{ $item->laporan->lokasi_kejadian }}</td>

    <td>{{ \Carbon\Carbon::parse($item->laporan->tanggal_kejadian)->format('d/m/Y') }}</td>

    <td>{{ \Carbon\Carbon::parse($item->tanggal_pengambilan)->format('d/m/Y') }}</td>

    <td>{{ $item->admin->nama_lengkap ?? '-' }}</td>
</tr>
      @empty
      <tr>
        <td colspan="11" style="text-align:center;padding:20px;color:#999;">Tidak ada data</td>
      </tr>
      @endforelse
    </tbody>
  </table>

  <div class="footer">
    Total: {{ $items->count() }} barang
  </div>

  <div class="no-print" style="text-align:center;margin-top:24px;">
    <button onclick="window.print()"
      style="background:black;color:white;border:none;padding:10px 28px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">
      Cetak / Simpan PDF
    </button>
  </div>

</body>
</html>