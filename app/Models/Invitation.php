<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    use HasFactory;

    // Specify the primary key if it's not 'id'
    protected $primaryKey = 'id'; // Your invitations table uses 'id' as primary key

    // Specify the table name if it's not the plural form of the model name
    protected $table = 'invitations'; // Your table is 'invitations'

    // Define which attributes are mass assignable
    protected $fillable = [
        'email',
        'role',
        'token',
        'expires_at',
        // 'created_at' and 'updated_at' are automatically handled by timestamps()
    ];

    // NEW: Cast these attributes to Carbon instances
    protected $casts = [
        'expires_at' => 'datetime',
        'created_at' => 'datetime', // Assuming created_at is also a timestamp
        'updated_at' => 'datetime', // Assuming updated_at is also a timestamp
    ];
}