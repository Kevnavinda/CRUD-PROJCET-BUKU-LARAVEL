<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; 

class Buku extends Model{
    use HasFactory;

    protected $table = 'buku';
    protected $fillable = ['nama_buku', 'tanggal_terbit', 'kode_buku', 'penerbit_id'];

    public function penerbit(){
        return $this->belongsTo(penerbit::class);
    }

    public function kategori(){
        return $this->belongsToMany(Kategori::class, 'buku_kategoris', 'buku_id', 'kategori_id');
    }
}
