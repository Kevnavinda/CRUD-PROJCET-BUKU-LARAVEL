<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    /** @use HasFactory<\Database\Factories\KategoriFactory> */
    protected $table = 'kategoris';
    protected $fillable = ['nama_kategori'];

    use HasFactory;
    public function buku()
    {
        return $this->belongsToMany(Buku::class, 'buku_kategoris', 'kategori_id', 'buku_id');
    }
}
