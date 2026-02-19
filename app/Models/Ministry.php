<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ministry extends Model
{
    use HasFactory;

    protected $primaryKey = 'ministry_id';

    protected $fillable = [
        'government_ministry',
        'description',
    ];

    // Relationship: A ministry has many users
    public function users()
    {
        return $this->hasMany(User::class, 'ministry_id', 'ministry_id');
    }
}
