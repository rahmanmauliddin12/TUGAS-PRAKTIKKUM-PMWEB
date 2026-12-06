@extends('layouts.app')

@section('title', 'Tambah Perusahaan | CarrerGo Admin')

@section('content')
<h3>Input Perusahaan</h3>
<div class="form-box">
  <form action="{{ url('/perusahaan/store') }}" method="post" enctype="multipart/form-data">
    @csrf

    <label for="nama_perusahaan">Nama Perusahaan</label>
    <input class="input" type="text" name="nama_perusahaan" id="nama_perusahaan" maxlength="100"
      placeholder="Nama perusahaan" value="{{ old('nama_perusahaan') }}">
    @error('nama_perusahaan')
    <p class="error-text">{{ $message }}</p>
    @enderror

    <label for="lokasi">Lokasi</label>
    <input class="input" type="text" name="lokasi" id="lokasi" maxlength="100"
      placeholder="Kota / alamat" value="{{ old('lokasi') }}">
    @error('lokasi')
    <p class="error-text">{{ $message }}</p>
    @enderror

    <label for="deskripsi">Deskripsi</label>
    <textarea class="input" name="deskripsi" id="deskripsi" placeholder="Deskripsi perusahaan">{{ old('deskripsi') }}</textarea>
    @error('deskripsi')
    <p class="error-text">{{ $message }}</p>
    @enderror

    <label for="logo">Logo (JPG/PNG, maks. 2 MB, boleh dikosongkan)</label>
    <input type="file" name="logo" id="logo" accept=".jpg,.jpeg,.png">
    @error('logo')
    <p class="error-text">{{ $message }}</p>
    @enderror

    <button type="submit" class="btn btn-simpan" name="simpan">Simpan</button>
    <a class="btn" href="/perusahaan" style="margin-top: 18px;">Batal</a>
  </form>
</div>
@endsection
