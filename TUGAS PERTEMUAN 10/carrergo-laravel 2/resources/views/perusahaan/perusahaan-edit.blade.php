@extends('layouts.app')

@section('title', 'Edit Perusahaan | CarrerGo Admin')

@section('content')
<h3>Edit Perusahaan</h3>
<div class="form-box">
  <form action="{{ url('/perusahaan/update/' . $perusahaan->id_perusahaan) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('put')

    <label for="nama_perusahaan">Nama Perusahaan</label>
    <input class="input" type="text" name="nama_perusahaan" id="nama_perusahaan" maxlength="100"
      placeholder="Nama perusahaan" value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan) }}">
    @error('nama_perusahaan')
    <p class="error-text">{{ $message }}</p>
    @enderror

    <label for="lokasi">Lokasi</label>
    <input class="input" type="text" name="lokasi" id="lokasi" maxlength="100"
      placeholder="Kota / alamat" value="{{ old('lokasi', $perusahaan->lokasi) }}">
    @error('lokasi')
    <p class="error-text">{{ $message }}</p>
    @enderror

    <label for="deskripsi">Deskripsi</label>
    <textarea class="input" name="deskripsi" id="deskripsi" placeholder="Deskripsi perusahaan">{{ old('deskripsi', $perusahaan->deskripsi) }}</textarea>
    @error('deskripsi')
    <p class="error-text">{{ $message }}</p>
    @enderror

    <label for="logo">Logo (kosongkan jika tidak diganti)</label>
    @if ($perusahaan->logo)
    <img src="{{ asset('img_perusahaan/' . $perusahaan->logo) }}" alt="Logo" width="120px" style="display: block; margin-bottom: 8px;">
    @endif
    <input type="file" name="logo" id="logo" accept=".jpg,.jpeg,.png">
    @error('logo')
    <p class="error-text">{{ $message }}</p>
    @enderror

    <button type="submit" class="btn btn-simpan" name="edit">Ubah</button>
    <a class="btn" href="/perusahaan" style="margin-top: 18px;">Batal</a>
  </form>
</div>
@endsection
