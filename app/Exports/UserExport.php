<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;

    public function collection()
    {
        return User::all();
    }

    public function headings(): array
    {
        return ['ID', 'name', 'email', 'role'];
    }

    public function map($user):array
    {
        return [
            ++$this->key,
            $user->name,
            $user->email,
            $user->role,
        ];
    }
}
