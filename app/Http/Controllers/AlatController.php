<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AlatController extends Controller
{
    /** Daftar data (DataTables memproses pencarian, urutan, paginasi di sisi browser) */
    public function index()
    {
        $alat = Alat::orderBy('id_alat')->get();

        return view('admin.alat.index', compact('alat'));
    }

    public function create()
    {
        return view('admin.alat.create', $this->opsi());
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            $this->aturan(true),
            $this->pesan(),
            $this->atribut()
        );

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('alat', 'public');
        }

        Alat::create($data);

        return redirect()->route('admin.alat.index')
            ->with('success', 'Data alat berhasil ditambahkan.');
    }

    public function show(Alat $alat)
    {
        return view('admin.alat.show', compact('alat'));
    }

    public function edit(Alat $alat)
    {
        return view('admin.alat.edit', ['alat' => $alat] + $this->opsi());
    }

    public function update(Request $request, Alat $alat)
    {
        $data = $request->validate(
            $this->aturan(false),
            $this->pesan(),
            $this->atribut()
        );

        if ($request->hasFile('gambar')) {
            if ($alat->gambar) {
                Storage::disk('public')->delete($alat->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('alat', 'public');
        } else {
            unset($data['gambar']); // tidak mengganti gambar lama
        }

        $alat->update($data);

        return redirect()->route('admin.alat.index')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        if ($alat->gambar) {
            Storage::disk('public')->delete($alat->gambar);
        }
        $alat->delete();

        return redirect()->route('admin.alat.index')
            ->with('success', 'Data alat berhasil dihapus.');
    }

    /** Export laporan PDF (dibuka di tab baru, bisa langsung diunduh dari viewer) */
    public function exportPdf()
    {
        $alat = Alat::orderBy('id_alat')->get();

        return Pdf::loadView('admin.alat.pdf', [
                'alat'    => $alat,
                'dicetak' => now()->translatedFormat('d F Y, H:i') . ' WIB',
            ])
            ->setPaper('a4', 'landscape')
            ->stream('laporan-data-alat-musik.pdf');
    }

    // ------------------------------------------------------------------

    private function opsi(): array
    {
        return [
            'daftarJenis'   => Alat::JENIS,
            'daftarKondisi' => Alat::KONDISI,
            'daftarStatus'  => Alat::STATUS,
        ];
    }

    private function aturan(bool $baru): array
    {
        return [
            'gambar'     => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_alat'  => ['required', 'string', 'max:100'],
            'jenis'      => ['required', Rule::in(Alat::JENIS)],
            'kondisi'    => ['required', Rule::in(Alat::KONDISI)],
            'status'     => ['required', Rule::in(Alat::STATUS)],
            'merk'       => ['required', 'string', 'max:60'],
            'deskripsi'  => ['nullable', 'string', 'max:1000'],
            'harga' => ['required', 'integer', 'min:0'],
            'tahun_beli' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
        ];
    }

    private function pesan(): array
    {
        return [
            'required'   => ':attribute wajib diisi.',
            'string'     => ':attribute harus berupa teks.',
            'integer'    => ':attribute harus berupa angka.',
            'in'         => ':attribute yang dipilih tidak valid.',
            'image'      => ':attribute harus berupa gambar.',
            'mimes'      => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'uploaded'   => ':attribute gagal diunggah, ukuran file mungkin terlalu besar.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file'   => 'Ukuran :attribute maksimal :max KB.',
            'max.numeric' => ':attribute tidak boleh lebih dari :max.',
            'min.numeric' => ':attribute tidak boleh kurang dari :min.',
        ];
    }

    private function atribut(): array
    {
        return [
            'gambar'     => 'Gambar',
            'nama_alat'  => 'Nama alat',
            'jenis'      => 'Jenis',
            'kondisi'    => 'Kondisi',
            'status'     => 'Status',
            'merk'       => 'Merk',
            'deskripsi'  => 'Deskripsi',
            'tahun_beli' => 'Tahun beli',
            'harga' => 'Harga',
        ];
    }
}
