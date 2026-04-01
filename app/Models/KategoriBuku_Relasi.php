<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBuku_Relasi extends Model
{
    protected $table = 'kategoribuku_relasi';
    protected $primaryKey = 'KategoriBukuID';

    protected $fillable = [
        'BukuID',
        'KategoriID'
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'BukuID', 'BukuID');
    }

    public function kategori()
    {
        return $this->belongsTo(KategoriBuku::class, 'KategoriID', 'KategoriID');
    }
}
