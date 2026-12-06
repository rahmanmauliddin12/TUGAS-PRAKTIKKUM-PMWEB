<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Perusahaan</title>
  <style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 11pt; }
    .table-data { border-collapse: collapse; width: 100%; }
    .table-data tr th,
    .table-data tr td { border: 1px solid black; padding: 8px 10px; text-align: left; vertical-align: middle; }
    .table-data tr th { background-color: #04157a; color: white; }
    .table-data tr:nth-child(even) { background-color: #f2f2f2; }
    .logo { width: 50px; height: 50px; }
  </style>
</head>
<body>
  <h3>Data Perusahaan CarrerGo</h3>
  <p>Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>

  <table class="table-data">
    <thead>
      <tr>
        <th>No</th>
        <th>Logo</th>
        <th>Nama Perusahaan</th>
        <th>Lokasi</th>
        <th>Deskripsi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($dataPerusahaan as $item)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>
          @if ($item->logo && extension_loaded('gd') && file_exists(public_path('img_perusahaan/' . $item->logo)))
            <img class="logo" src="{{ public_path('img_perusahaan/' . $item->logo) }}" alt="Logo">
          @else
            -
          @endif
        </td>
        <td>{{ $item->nama_perusahaan }}</td>
        <td>{{ $item->lokasi }}</td>
        <td>{{ $item->deskripsi }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="5" align="center">Tidak ada data</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
