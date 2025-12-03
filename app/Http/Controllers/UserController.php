<?php

namespace App\Http\Controllers;

use App\Exports\UserExport;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $staff = User::whereIn('role', ['admin', 'staff'])->get();
        return view('admin.staff.index', compact('staff'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.staff.create');
    }

    public function login(Request $request)
    {
        $request->validate(
            [
                'email' => 'required',
                'password' => 'required',
            ],
            [
                'email.required' => 'Email Harus Diisi',
                'password.required' => 'Password Harus Diisi',
            ],
        );
        $data = $request->only(['email', 'password']);

        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login Berhasil sebagai admin!');
            } else {
                return redirect()->route('home')->with('success', 'Login berhasil dilakukan!');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal Login! coba lagi');
        }
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate(
        [
            'enter_name' => 'required|min:3',
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|min:8',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ],
        [
            'enter_name.required' => 'Nama Depan tidak boleh kosong',
            'enter_name.min' => 'Nama Depan harus diisi minimal 3 karakter',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email harus diisi dengan data valid',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password harus diisi minimal 8 karakter',
            'no_hp.required' => 'Number Handphone harus diisi',
            'alamat.required' => 'Alamat harus diisi',
        ],
    );

    $createUser = User::create([
        'name' => $request->enter_name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        // 'no_hp' => $request->no_hp,
        // 'alamat' => $request->alamat,
        'role' => 'user',
    ]);

    Pelanggan::create([
        'name' => $createUser->name,
        'email' => $createUser->email,
        'no_hp' => $request->no_hp,
        'alamat' =>  $request->alamat,
        'user_id' => $createUser->id,
    ]);

    if ($createUser) {
        return redirect()->route('login')->with('ok', 'Berhasil Membuat akun! Silahkan Login');
    } else {
        return redirect()->back()->with('error', 'Gagal! Silahkan Coba Lagi');
    }
}


    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Berhasil Logout! Silahkan login kembali untuk akses lengkap');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    public function storeUser(Request $request)
    {
        $request->validate(
            [
                'name' => 'required|min:3',
                'email' => 'required|email:dns',
                'password' => 'required|min:8',
            ],
            [
                'name.required' => 'Nama Wajib Diisi!!',
                'name.min' => 'Nama diisi minimal 3 karakter',
                'email.required' => 'Email Wajib Diisi!!',
                'password.required' => 'Password Wajib Diisi!!',
                'password.min' => 'Password diisi minimal 8 karakter',
            ],
        );
        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff',
        ]);
        if ($createData) {
            return redirect()->route('admin.staff.index')->with('success', 'Berhasil membuat data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $staff = User::findOrfail($id);
        return view('admin.staff.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
            [
                'name' => 'required|min:3',
                'email' => 'required|email:dns',
                'password' => 'required|min:8',
            ],
            [
                'name.required' => 'Nama Wajib Diisi!!',
                'name.min' => 'Nama diisi minimal 3 karakter',
                'email.required' => 'Email Wajib Diisi!!',
                'password.required' => 'Password Wajib Diisi!!',
                'password.min' => 'Password diisi minimal 8 karakter',
            ],
        );
        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'staff',
        ]);
        if ($createData) {
            return redirect()->route('admin.staff.index')->with('success', 'Berhasil membuat data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deleteData = User::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.staff.index')->with('success', 'Berhasil hapus Data!');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan Coba Lagi!');
        }
    }

    public function exportUser()
    {
        $file_name = 'data.product.xlsx';
        return Excel::download(new UserExport(), $file_name);
    }

    public function trash()
    {
        $staff = User::onlyTrashed()->get();
        return view('admin.staff.trash', compact('staff'));
    }

    public function restore($id)
    {
        $staff = User::onlyTrashed()->find($id);
        $staff->restore();
        return redirect()->route('admin.staff.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $staff =User::onlyTrashed()->find($id);
        $staff->forceDelete();
        return redirect()->back()->with('success', 'Berhasil Hapus Data Permanent');
    }
}
