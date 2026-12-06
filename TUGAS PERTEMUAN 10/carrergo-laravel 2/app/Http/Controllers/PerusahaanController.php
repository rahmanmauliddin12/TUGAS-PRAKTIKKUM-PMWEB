<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;

class PerusahaanController extends Controller
{
    // aturan validasi dipakai bersama oleh store() dan update()
    private function aturan()
    {
        return [
            'nama_perusahaan' => 'required|max:100',
            'lokasi'          => 'required|max:100',
            'deskripsi'       => 'required',
            'logo'            => 'nullable|file|mimes:png,jpg,jpeg|max:2048',
        ];
    }

    private function pesan()
    {
        return [
            'required' => ':attribute wajib diisi.',
            'mimes'    => ':attribute harus berupa file JPG atau PNG.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file' => ':attribute maksimal :max KB.',
        ];
    }

    private function namaKolom()
    {
        return [
            'nama_perusahaan' => 'Nama perusahaan',
            'lokasi'          => 'Lokasi',
            'deskripsi'       => 'Deskripsi',
            'logo'            => 'Logo',
        ];
    }

    // READ: tampilkan seluruh data perusahaan
    public function index()
    {
        $dataPerusahaan = Perusahaan::orderBy('id_perusahaan', 'desc')->get();
        return view('perusahaan.perusahaan', compact('dataPerusahaan'));
    }

    // tampilkan form tambah data
    public function create()
    {
        return view('perusahaan.perusahaan-entry');
    }

    // CREATE: simpan data baru
    public function store(Request $request)
    {
        $request->validate($this->aturan(), $this->pesan(), $this->namaKolom());

        // logo boleh dikosongkan
        $nama_logo = '';
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $nama_logo = uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('img_perusahaan'), $nama_logo);
        }

        Perusahaan::create([
            'nama_perusahaan' => $request->nama_perusahaan,
            'lokasi'          => $request->lokasi,
            'deskripsi'       => $request->deskripsi,
            'logo'            => $nama_logo,
        ]);

        return redirect('/perusahaan')->with('success', 'Data Perusahaan Berhasil Ditambahkan');
    }

    // tampilkan form edit
    public function edit($id_perusahaan)
    {
        $perusahaan = Perusahaan::findOrFail($id_perusahaan);
        return view('perusahaan.perusahaan-edit', compact('perusahaan'));
    }

    // UPDATE: ubah data
    public function update(Request $request, $id_perusahaan)
    {
        $request->validate($this->aturan(), $this->pesan(), $this->namaKolom());

        $perusahaan = Perusahaan::findOrFail($id_perusahaan);

        // jika ada logo baru, hapus logo lama lalu simpan yang baru
        if ($request->hasFile('logo')) {
            if ($perusahaan->logo !== '') {
                File::delete(public_path('img_perusahaan/' . $perusahaan->logo));
            }
            $logo = $request->file('logo');
            $nama_logo = uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('img_perusahaan'), $nama_logo);
            $perusahaan->logo = $nama_logo;
        }

        $perusahaan->update([
            'nama_perusahaan' => $request->nama_perusahaan,
            'lokasi'          => $request->lokasi,
            'deskripsi'       => $request->deskripsi,
        ]);

        return redirect('/perusahaan')->with('success', 'Data Perusahaan Berhasil Diubah');
    }

    // tampilkan halaman konfirmasi hapus
    public function delete($id_perusahaan)
    {
        $perusahaan = Perusahaan::findOrFail($id_perusahaan);
        return view('perusahaan.perusahaan-hapus', compact('perusahaan'));
    }

    // DELETE: hapus data beserta file logonya
    public function destroy($id_perusahaan)
    {
        $perusahaan = Perusahaan::findOrFail($id_perusahaan);

        if ($perusahaan->logo !== '') {
            File::delete(public_path('img_perusahaan/' . $perusahaan->logo));
        }
        $perusahaan->delete();

        return redirect('/perusahaan')->with('success', 'Data Perusahaan Berhasil Dihapus');
    }

    // REPORT: cetak data perusahaan ke file PDF dengan DOMPDF
    public function cetak()
    {
        $dataPerusahaan = Perusahaan::orderBy('id_perusahaan')->get();

        $pdf = Pdf::loadView('perusahaan.perusahaan-cetak', compact('dataPerusahaan'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-perusahaan.pdf');
    }

}
