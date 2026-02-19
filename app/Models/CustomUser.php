<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomUser extends Model
{
    protected $table = 'user'; // matches your database
    protected $primaryKey = 'user_id'; // matches SQL PK
    public $timestamps = false;

    protected $fillable = [
        'full_name', 'username', 'email', 'password', 'role',
        'department', 'phone_number', 'created_at', 'ministry_id'
    ];

    public function ministry() {
        return $this->belongsTo(Ministry::class, 'ministry_id');
    }
}
