<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DosenStudentRecapExport implements FromArray, WithHeadings
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Mahasiswa',
            'NIS/NIM',
            'Modul Terdaftar',
            'Sering Login (Kali)',
            'Terakhir Login',
            'Total Poin Keseluruhan',
            'Rata-rata Nilai Kuis',
            'Progress Materi Modul'
        ];
    }
}
