<?php

namespace App\Exports;

use App\Models\Pelanggan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PelangganExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $rowNumber = 0;

    public function collection()
    {
        return Pelanggan::all();
    }

    public function headings(): array
    {
        return ['no', 'nama', 'email', 'no_hp', 'alamat'];
    }

    public function map($pelanggan): array
    {
        return [
            ++$this->rowNumber,
            $pelanggan->user->name,
            $pelanggan->user->email,
            $pelanggan->no_hp,
            $pelanggan->alamat,
        ];
    }
}
