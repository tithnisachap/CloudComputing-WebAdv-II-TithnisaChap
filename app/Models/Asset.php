<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * Laravel is smart enough to guess 'assets', but this makes it explicit.
     */
    protected $table = 'assets';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'asset_id';

    /**
     * Indicates if the model should be timestamped.
     * Your table does not have created_at or updated_at columns, so this must be false.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     * This now matches the columns in your .sql file.
     */
    protected $fillable = [
        'asset_name',
        'description',
        'status',
        'buy_at',
        'category_id',
    ];

    /**
     * Define the relationship to the Category model.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}