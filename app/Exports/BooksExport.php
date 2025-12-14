<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BooksExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;

    public function collection()
    {
        return Book::all(); // semua buku, bisa filter soft delete kalau mau
    }

    public function headings(): array
    {
        return ['ID', 'Title', 'Author Name', 'ISBN', 'Price', 'Description', 'Cover Image', 'Created At', 'Updated At'];
    }

    public function map($book):array
    {
        return [
            ++$this->key,
            $book->title,
            $book->author_name,
            $book->isbn,
            $book->price,
            $book->description,
            asset('storage') . "/" . $book->cover_image,
        ];
    }
}
