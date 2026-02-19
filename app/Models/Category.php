<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $primaryKey = 'category_id';

    protected $fillable = [
        'category_name',
        'description',
    ];

    // Relationship: A category has many assets
    public function assets()
    {
        return $this->hasMany(Asset::class, 'category_id', 'category_id');
    }
}
