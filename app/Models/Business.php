<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = [
        'title', 'description', 'address', 'phone', 'website',
        'google_map_link', 'is_featured', 'status', 'image'
    ];

    public function reviews()
    {
        return $this->hasMany(BusinessReview::class);
    }
}
