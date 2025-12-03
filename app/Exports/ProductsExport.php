<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $rowNumber = 0;

    public function collection()
    {
        return Product::all();
    }

    public function headings():array
    {
        return ['no', 'product_name', 'price_product', 'category_id', 'img_url', 'description'];
    }

    public function map($product):array
    {
        return [
            ++$this->rowNumber,
            $product->product_name,
            $product->price_product,
            $product->category_id,
            asset('storage/' . $product->img_url),
            $product->description
        ];
    }
}
