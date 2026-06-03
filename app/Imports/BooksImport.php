<?php

namespace App\Imports;

use App\Models\Books;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BooksImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Books([
            'title'        => $row['title'],
            'author'       => $row['author'],
            'year'         => $row['year'],
            'publisher'    => $row['publisher'],
            'city'         => $row['city'],
            'bookshelf_id' => $row['bookshelf_id'],
        ]);
    }
}