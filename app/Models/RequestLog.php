<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CustomUser;

class RequestLog extends Model
{
    use HasFactory;

    protected $primaryKey = 'log_id';

    protected $fillable = [
        'request_id',
        'changed_by',
        'role',
        'status_from',
        'status_to',
        'change_time',
    ];

    // Relationship: A log belongs to an asset request
    public function assetRequest()
    {
        return $this->belongsTo(AssetRequest::class, 'request_id', 'request_id');
    }

    // Relationship: A log was changed by a user
    public function changedBy()
    {
        return $this->belongsTo(CustomUser::class, 'changed_by');
    }
}
