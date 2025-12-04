<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\penerbit;
use Illuminate\Container\Attributes\Auth as AuthAttributes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Buku::with('penerbit', 'kategori');
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_buku', 'like', "%$search%");
        }

        if ($request->filled('kategori')) {
            $query->whereHas('kategori', function ($q) use ($request) {
                $q->where('kategoris.id', $request->kategori);
            });
        }

        $data1 = $query->paginate(10);
        $kategoris = \App\Models\Kategori::all();

        return view('barang.index', compact('data1', 'kategoris'));
    }
    public function about()
    {
        $brand = 'KEVNA';

        return view('about', ['nama' => $brand, 'tahun' => 19]);
    }
    public function contact()
    {
        return view('contact');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // abort_unless(Gate::allows('create-delete-buku'),403);
        // Gate::authorize('create-delete-buku');

        $kategori = Kategori::all();
        $penerbit = penerbit::all();
        return view('barang.create', ['penerbit' => $penerbit], ['kategori' => $kategori]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Gate::authorize('create-delete-buku');

        $request->validate([
            'nama_buku' => 'required|string|max:255',
            'tanggal_terbit' => 'required|date',
            'kode_buku' => 'required|string|unique:buku,kode_buku',
            'penerbit_id' => 'required|exists:penerbits,id',
            'kategori' => 'required|array',
            'kategori.*' => 'exists:kategoris,id',
        ]);
        $buku = Buku::create([
            'nama_buku' => $request->nama_buku,
            'tanggal_terbit' => $request->tanggal_terbit,
            'kode_buku' => $request->kode_buku,
            'penerbit_id' => $request->penerbit_id,
        ]);
        $buku->kategori()->attach($request->kategori);

        return redirect()->route('barang.index')->with('success', 'Buku berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $barang = Buku::with('penerbit', 'kategori')->findOrFail($id);
        return view('barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Gate::authorize('create-delete-buku');

        $barang = Buku::with('penerbit', 'kategori')->findOrFail($id);
        $kategori = Kategori::all();
        $penerbit = penerbit::all();

        return view('barang.edit', compact('barang', 'kategori', 'penerbit'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Gate::authorize('create-delete-buku');

        $request->validate([
            'nama_buku' => 'required|string|max:255',
            'tanggal_terbit' => 'required|date',
            'kode_buku' => 'required|string|unique:buku,kode_buku,' . $id,
            'penerbit_id' => 'required|exists:penerbits,id',
            'kategori' => 'required|array',
            'kategori.*' => 'exists:kategoris,id',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->except('kategori'));

        $buku->kategori()->sync($request->kategori);

        // 🔽 Redirect ke halaman show
        return redirect()->route('barang.show', $buku->id)->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        // Gate::authorize('create-delete-buku');

        $barang = Buku::findOrFail($id);
        $barang->delete();
        return redirect()->route('barang.index');
    }
}
