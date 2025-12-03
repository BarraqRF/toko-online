<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function chartData()
    {
        $data = [
            'jmlKategori' => Category::count(),
            'jmlProduct' => Product::count(),
            'jmlPelanggan' => Pelanggan::count(),
        ];
        return view('admin.dashboard', compact('data'));
    }
}
