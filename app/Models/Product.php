<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'subcategory_id',
        'name',
        'description',
        'image',
        'old_price',
        'new_price',
        'slug',
    ];

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    /**
     * Use the slug for route model binding instead of the id.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
