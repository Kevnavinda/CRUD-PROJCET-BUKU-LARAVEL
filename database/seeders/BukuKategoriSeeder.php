<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Database\Factories\KategoriFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BukuKategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kategori::factory(5)->create();

        $bukus = Buku::all();

        foreach($bukus as $buku){
            $jumlah = rand(1,3);
            $kategoriIds = Kategori::inRandomOrder()->limit($jumlah)->pluck('id');
            $buku->kategori()->attach($kategoriIds);
        }
    }
}
