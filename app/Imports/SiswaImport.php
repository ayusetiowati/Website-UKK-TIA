<?php

namespace App\Imports;

use App\Models\Siswas;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SiswaImport implements ToModel, WithHeadingRow
{
    /**
     * Map setiap baris dari file Excel ke model Siswas
     */
    public function model(array $row)
    {
        return new Siswas([
            'nisn'  => $row['nisn'],
            'nama'  => $row['nama'],
            'kelas' => $row['kelas'],
            'jurusan'=> $row['jurusan'] ?? null,
        ]);
    }
}
