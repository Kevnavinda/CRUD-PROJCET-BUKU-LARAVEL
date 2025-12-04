<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penerbit;

class PenerbitController extends Controller
{
    public function penerbit(string $id)
    {
        $terbit = Penerbit::findOrFail($id);

        return view('barang.penerbit', ['terbit' => $terbit]);
    }
}


