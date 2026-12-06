@extends('layouts.app')

@section('title', 'Hapus Perusahaan | CarrerGo Admin')

@section('content')
<h3>Hapus Perusahaan</h3>
<div class="form-box">
  <h4>Ingin menghapus data "{{ $perusahaan->nama_perusahaan }}"?</h4>
  <form action="{{ url('/perusahaan/destroy/' . $perusahaan->id_perusahaan) }}" method="post">
    @csrf
    @method('delete')
    <button type="submit" class="btn btn-hapus" name="hapus" style="margin-top: 18px;">Ya, Hapus</button>
    <a class="btn" href="/perusahaan" style="margin-top: 18px;">Tidak</a>
  </form>
</div>
@endsection
