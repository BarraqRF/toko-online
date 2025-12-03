<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $rowNumber = 0;
    public function collection()
    {
        return User::all();
    }

    public function headings(): array
    {
        return ['No', 'name', 'email', 'role'];
    }

    public function map($staff): array
    {
        return [
            ++$this->rowNumber,
            $staff->name,
            $staff->email,
            $staff->role
        ];
    }
}
