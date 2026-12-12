<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pesan extends Model
{
    protected $table = 'pesan';
    protected $fillable = ['alat_id', 'nama', 'email', 'telepon', 'isi', 'status'];
    public function alat() { return $this->belongsTo(Alat::class, 'alat_id', 'id_alat'); }
}
