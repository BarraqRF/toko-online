<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required',
            'price_product' => 'required|numeric',
            'category_id' => 'required',
            'img_url' => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ],[
            'product_name.required' => 'Nama Product Harus Diisi',
            'price_product.required' => 'Harga Product Harus Diisi',
            'price_product.numeric' => 'Harga product harus diisi dengan angka',
            'category_id.required' => 'Category Product harus diisi',
            'img_url.required' => 'Gambar Product harus diisi',
            'img_url.mimes' => 'Gambar file harus diisi berupa JPG/JPGE/PNG/SVG/WEBPG',
            'description.required' => 'Deskripsi Product harus diisi',
            'description.min' => 'Deskripsi Product minimal harus diisi 10 karakter'
        ]);

        $gambar = $request->file('img_url');
        $namaGambar = Str::random(3) . "-img_url." . $gambar->getClientOriginalExtension();
        $path = $gambar->storeAs("img_url", $namaGambar, "public");

        $createData = Product::create([
            'product_name' => $request->product_name,
            'price_product' => $request->price_product,
            'category_id' => $request->category_id,
            'img_url' => $path,
            'description' => $request->description
        ]);
        if ($createData) {
            return redirect()->route('admin.products.index')->with('success', 'Berhasil Tambah Data');
        } else {
            return redirect()->back()->with('failed', 'Gagal! Silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit($id)
{
    $product = Product::find($id);
    if (!$product) {
        return redirect()->route('admin.products.index')->with('error', 'Data tidak ditemukan');
    }

    $categories = Category::all();
    return view('admin.product.edit', compact('product', 'categories'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'product_name' => 'required',
            'price_product' => 'required|numeric',
            'category_id' => 'required',
            'img_url' => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ],[
            'product_name.required' => 'Nama Product Harus Diisi',
            'price_product.required' => 'Harga Product Harus Diisi',
            'price_product.numeric' => 'Harga product harus diisi dengan angka',
            'category_id.required' => 'Category Product harus diisi',
            'img_url.required' => 'Gambar Product harus diisi',
            'img_url.mimes' => 'Gambar file harus diisi berupa JPG/JPGE/PNG/SVG/WEBPG',
            'description.required' => 'Deskripsi Product harus diisi',
            'description.min' => 'Deskripsi Product minimal harus diisi 10 karakter'
        ]);

        //data sebelumnya
        $product = Product::find($id);
        //jika ada file poster baru
        if ($request->file('img_url')) {
            $fileSebelumnya = storage_path("app/public/" . $product['img_url']);
            //file_exists() : cek apakah file ada di storage/app/public/nama.jpg
            if (file_exists($fileSebelumnya)) {
                // unlink() : hapus
                unlink($fileSebelumnya);
            }

            // $request->file('name_input') : ambil file yang diupload
            $gambar = $request->file('img_url');
            //buat nama baru, nama acak untuk membedakan tiap file
            // abcde-img_url.jpg
            //getClientOriginalExtension() : ambil extensi file
            $namaGambar = Str::random(5) . "-img_url." . $gambar->getClientOriginalExtension(); //str::random buat nge generate karakter acak
            // storeAs() : menyimpan file. format storeAs('namafolder', namafilem 'visibilty')
            //hasil storeAs() berupa alamat file, visibilty : public/private
            $path = $gambar->storeAs("img_url", $namaGambar, "public");
        }

        $updateData = Product::where('id', $id)->update([
            'product_name' => $request->product_name,
            'price_product' => $request->price_product,
            'category_id' => $request->category_id,
            'img_url' => $path ?? $product->img_url,
            'description' => $request->description
        ]);
        if ($updateData) {
            return redirect()->route('admin.products.index')->with('success', 'Berhasil ubah data');
        }else {
            return redirect()->back()->with('error', 'Gagal silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        $product->delete();

        if ($product) {
            return redirect()->route('admin.products.index')->with('success', 'Berhasil menghapus');
        } else {
            return redirect()->back()->with('failed')->with('Gagal! Silahkan Coba lagi');
        }
    }

    public function exportProduct()
    {
        $file_name = 'data.product.xlsx';
        return Excel::download(new ProductsExport(), $file_name);
    }

    public function trash()
    {
        $product = Product::onlyTrashed()->get();
        return view('admin.product.trash', compact('product'));
    }

    public function restore($id)
    {
        $product = Product::onlyTrashed()->find($id);
        $product->restore();
        return redirect()->route('admin.products.index')->with('success', 'Berhasil mengembalikan data!!');
    }

    public function deletePermanent($id)
    {
        $product = Product::onlyTrashed()->find($id);

        $photo_path =  storage_path("app/public/" . $product['img_url']);

        if (file_exists($photo_path)) {
            unlink($photo_path);
        }

        $product->forceDelete();
        return redirect()->back()->with('success', 'Berhasil Hapus Data Secara Permanent!!');
    }

    public function chartData()
    {
        $products = Product::get()->groupBy(function($product) {
            return $product->created_at->format('Y-m-d');
        });

        $labels = array_keys($products->toArray());
        $data = [];

        foreach ($products as $group) {
            $data[] = $group->count();
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
}
