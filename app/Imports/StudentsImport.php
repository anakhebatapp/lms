<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Require name and email
        if (empty($row['name']) || empty($row['email'])) {
            return null;
        }

        // Skip if email exists
        if (User::where('email', $row['email'])->exists()) {
            return null;
        }

        return new User([
            'name'        => $row['name'],
            'email'       => $row['email'],
            'nis'         => $row['nis'] ?? null,
            'phone'       => $row['phone'] ?? null,
            'institution' => $row['institution'] ?? null,
            'password'    => Hash::make($row['password'] ?? 'mahasiswa123'),
            'role'        => 'mahasiswa', // Force role as mahasiswa
        ]);
    }
}
