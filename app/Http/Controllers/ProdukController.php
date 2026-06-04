<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Produk::all();

        return view('produk.index', compact('produk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('produk.create',compact('kategori'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $aturan = [
            'nama' => 'required',
            'kategori' => 'required',
            'qty' => 'required|numeric',
            'beli' => 'required|numeric',
            'jual' => 'required|numeric',
        ];

        $pesan = [
            'required' => 'Data ini wajib diisi!',
            'numeric' => 'Mohon isi dengan angka'
        ];

        $this->validate($request, $aturan, $pesan);

        produk::create([
            'nama' => $request->nama,
            'id_kategori' => $request->kategori,
            'qty' => $request->qty,
            'harga_beli' => $request->beli,
            'harga_jual' => $request->jual,
        ]);

        return redirect()->route('produk.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Mengambil data produk berdasarkan ID
        $produk = Produk::where('id', $id)->first();
        
        // Mengirim data ke view produk.show
        return view('produk.show', compact('produk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $produk = produk::where('id', $id)->first();
        $kategori = kategori::all(); 
        return view('produk.edit', compact('produk', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        produk::where('id', $id)->update([
            'nama'         => $request->nama,
            'id_kategori'  => $request->kategori,
            'qty'          => $request->qty,
            'harga_beli'   => $request->beli,
            'harga_jual'   => $request->jual,
        ]);
        return redirect()->route('produk.index');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        produk::where('id', $id)->delete();
        return redirect()->route('produk.index');
    }
}
