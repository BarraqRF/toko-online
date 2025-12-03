<?php

namespace App\Http\Controllers;

use App\Exports\PelangganExport;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        // $user = User::all();
        // $pelanggan = Pelanggan::with('user')->get();

        $pelanggans = User::where('role', 'user')->has('pelanggan')->get();
        // dd($pelanggans);
        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }


    public function show()
    {
        //
    }

    public function edit($id)
    {
        // dd('test');
        // karena yang dikirim dari view adalah id user, cari lewat user_id
        $pelanggan = Pelanggan::where('user_id', $id)->with('user')->first();

        if (!$pelanggan) {
            return redirect()->route('home')->with('error', 'Data pelanggan tidak ditemukan!');
        }

        return view('edit', compact('pelanggan'));
    }


public function update(Request $request, $id)
{
    $request->validate([
        'no_hp' => 'required|string|max:20',
        'alamat' => 'required|string',
    ]);

    // karena yang dikirim dari form adalah user_id
    $updateData = Pelanggan::where('user_id', $id)->update([
        'no_hp' => $request->no_hp,
        'alamat' => $request->alamat,
    ]);

    if ($updateData) {
        return redirect()->route('home')->with('success', 'Data pelanggan berhasil diupdate!');
    } else {
        return redirect()->back()->with('error', 'Gagal coba lagi');
    }
}



    public function destroy($id)
    {
        // User::where('id', $id)->delete();

        User::where('role', 'user')
            ->where('id', $id)
            ->has('pelanggan')
            ->delete();

        return redirect()->route('admin.pelanggan.index')->with('success', 'Berhasil Hapus Data');
    }

    public function trash()
    {
        // $pelanggans = Pelanggan::onlyTrashed()->with(['user'])->get();

        $pelanggans = User::onlyTrashed()
            ->where('role', 'user')
            ->has('pelanggan')
            ->get();

        return view('admin.pelanggan.trash', compact('pelanggans'));
    }

    public function restore($id)
    {
        // $pelanggan = Pelanggan::onlyTrashed()->find($id);
        User::onlyTrashed()
            ->where('role', 'user')
            ->where('id', $id)
            ->has('pelanggan')
            ->restore();

        return redirect()->route('admin.pelanggan.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
          User::onlyTrashed()
            ->where('role', 'user')
            ->where('id', $id)
            ->has('pelanggan')
            ->forceDelete();
        return redirect()->back()->with('success', 'Berhasil Hapus Data Permanent');
    }

    public function exportPelanggan()
    {
        $file_name = "data-film.xlsx";
        return Excel::download(new PelangganExport, $file_name);
    }
}
