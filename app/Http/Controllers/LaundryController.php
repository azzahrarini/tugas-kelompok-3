<?php

namespace App\Http\Controllers;

use App\Models\laundry;
use Illuminate\Http\Request;

class LaundryController extends Controller
{
   public function index()
    {
        $laundries = Laundry::all();

        return view('laundry.index', compact('laundries'));
    }

    public function create()
    {
        return view('laundry.create');
    }

    public function store(Request $request)
    {
        Laundry::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'jenis_layanan' => $request->jenis_layanan,
            'berat' => $request->berat,
            'harga' => $request->harga,
            'sudah_diambil' => $request->has('sudah_diambil'),
            'tanggal_masuk' => $request->tanggal_masuk,
        ]);

        return redirect('/laundry');
    }

    public function edit($id)
    {
        $laundry = Laundry::findOrFail($id);

        return view('laundry.edit', compact('laundry'));
    }

    public function update(Request $request, $id)
    {
        $laundry = Laundry::findOrFail($id);

        $laundry->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'jenis_layanan' => $request->jenis_layanan,
            'berat' => $request->berat,
            'harga' => $request->harga,
            'sudah_diambil' => $request->has('sudah_diambil'),
            'tanggal_masuk' => $request->tanggal_masuk,
        ]);

        return redirect('/laundry');
    }

    public function destroy($id)
    {
        $laundry = Laundry::findOrFail($id);

        $laundry->delete();

        return redirect('/laundry');
    }
}
