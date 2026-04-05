<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialResponse extends Model
{
    protected $fillable = [
        'material_id',
        'user_id',
        'content',
        'type',
        'grade',
        'feedback',
        'parent_id'
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(MaterialResponse::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(MaterialResponse::class, 'parent_id');
    }
}
