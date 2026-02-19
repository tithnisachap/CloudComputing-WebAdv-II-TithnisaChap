<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetRequest extends Model
{
    use HasFactory;

    protected $primaryKey = 'request_id';
    protected $table = 'asset_requests';

    // NEW: Disable Laravel's automatic created_at and updated_at
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'asset_id',
        'request_date',
        'pickup_date',
        'reason',
        'status',
        'approved_by',
        'approved_at',
        'returned_at',
        'return_condition',
        'return_remarks',
        'return_photo_path',
    ];

    // Keep casts for existing columns, but remove created_at/updated_at if timestamps are false
    protected $casts = [
        'request_date' => 'date',
        'pickup_date' => 'date',
        'approved_at' => 'datetime',
        'returned_at' => 'datetime',
        // Remove 'created_at' and 'updated_at' from casts if public $timestamps = false;
        // 'created_at' => 'datetime',
        // 'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'user_id');
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id', 'asset_id');
    }
}