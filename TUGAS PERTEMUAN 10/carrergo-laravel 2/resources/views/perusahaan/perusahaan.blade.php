@extends('layouts.app')

@section('title', 'Perusahaan | CarrerGo Admin')

@section('content')
<h3>Data Perusahaan</h3>

<div class="aksi-bar">
  <a class="btn btn-tambah" href="/perusahaan/tambah">Tambah Data</a>
  <a class="btn btn-cetak" href="/perusahaan/cetak">Cetak PDF</a>
</div>

<table class="table-data">
  <thead>
    <tr>
      <th style="width: 5%">No</th>
      <th style="width: 15%">Logo</th>
      <th>Nama Perusahaan</th>
      <th>Lokasi</th>
      <th style="width: 30%">Deskripsi</th>
      <th style="width: 15%">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($dataPerusahaan as $item)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>
        @if ($item->logo)
          <img src="{{ asset('img_perusahaan/' . $item->logo) }}" alt="Logo">
        @else
          -
        @endif
      </td>
      <td>{{ $item->nama_perusahaan }}</td>
      <td>{{ $item->lokasi }}</td>
      <td>{{ $item->deskripsi }}</td>
      <td>
        <a class="btn-edit" href="/perusahaan/edit/{{ $item->id_perusahaan }}">Edit</a> |
        <a class="btn-delete" href="/perusahaan/hapus/{{ $item->id_perusahaan }}">Hapus</a>
      </td>
    </tr>
    @empty
    <tr>
      <td colspan="6" align="center">Data Kosong</td>
    </tr>
    @endforelse
  </tbody>
</table>
@endsection