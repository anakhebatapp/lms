<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateSetting extends Model
{
    protected $fillable = [
        'dosen_name',
        'signature_path',
        'cert_number_prefix',
    ];

    /**
     * Get or create the singleton settings record.
     */
    public static function current()
    {
        return static::firstOrCreate([], [
            'cert_number_prefix' => 'CERT/LKB/',
        ]);
    }
}
