<?php
namespace App\Http\Controllers;
use App\Models\Pesan;
use Illuminate\Http\Request;
class PesanController extends Controller
{
    public function store(Request $r)
    {
        $data = $r->validate([
            'alat_id' => 'nullable|exists:alat_musik,id_alat',
            'nama' => 'required|string|max:80',
            'email' => 'required|email|max:120',
            'telepon' => ['nullable', 'regex:/^[0-9+ \-]{8,20}$/'],
            'isi' => 'required|string|min:10|max:1000',
        ]);
        Pesan::create($data);
        return back()->with('success', 'Message sent. Thank you.');
    }
    public function index() { return view('admin.pesan.index', ['pesan' => Pesan::with('alat')->latest()->paginate(8)]); }
    public function show(Pesan $pesan)
    {
        if ($pesan->status === 'Baru') $pesan->update(['status' => 'Dibaca']);
        return view('admin.pesan.show', compact('pesan'));
    }
    public function update(Pesan $pesan) { $pesan->update(['status' => 'Dibalas']); return back()->with('success', 'Ditandai sudah dibalas.'); }
    public function destroy(Pesan $pesan) { $pesan->delete(); return redirect()->route('admin.pesan.index')->with('success', 'Pesan dihapus.'); }
}
