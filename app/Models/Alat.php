<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat_musik';
    protected $primaryKey = 'id_alat';

    protected $fillable = [
        'gambar', 'nama_alat', 'jenis', 'kondisi', 'status',
        'merk', 'deskripsi', 'tahun_beli', 'harga',
    ];

    public const JENIS = [
        'Gitar', 'Bass', 'Keyboard', 'Drum', 'Alat Tiup',
        'Alat Gesek', 'Mikrofon', 'Synthesizer', 'Amplifier', 'Lainnya',
    ];
    public const KONDISI = ['Baik', 'Perlu Servis', 'Rusak'];
    public const STATUS = ['Tersedia', 'Dipesan', 'Perawatan'];

    /** Kode tampilan, contoh: AL-001 */
    protected function kode(): Attribute
    {
        return Attribute::get(fn () => 'AL-' . str_pad((string) $this->id_alat, 3, '0', STR_PAD_LEFT));
    }

    protected function gambarPath(): Attribute
    {
        return Attribute::get(function () {
            $f = str_starts_with($this->gambar ?? '', 'assets/') ? public_path($this->gambar) : storage_path('app/public/' . $this->gambar);
            return $this->gambar && is_file($f) ? $f : null;
        });
    }
    protected function gambarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->gambar_path ? asset((str_starts_with($this->gambar, 'assets/') ? '' : 'storage/') . $this->gambar) : null);
    }
    protected function rupiah(): Attribute
    {
        return Attribute::get(fn () => 'Rp ' . number_format((int) $this->harga, 0, ',', '.'));
    }
    public static function en(string $v): string
    {
        return ['Gitar'=>'Guitars','Keyboard'=>'Keys','Drum'=>'Drums','Amplifier'=>'Amps','Mikrofon'=>'Microphones','Baik'=>'Good','Perlu Servis'=>'Needs service','Rusak'=>'For repair','Tersedia'=>'Available','Dipesan'=>'Reserved','Perawatan'=>'In workshop'][$v] ?? $v;
    }

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        return $query->when($kata, function ($q, $kata) {
            $q->where(function ($w) use ($kata) {
                $w->where('nama_alat', 'like', "%{$kata}%")
                  ->orWhere('merk', 'like', "%{$kata}%")
                  ->orWhere('jenis', 'like', "%{$kata}%");
            });
        });
    }
}
