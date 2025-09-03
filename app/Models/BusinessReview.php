<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessReview extends Model
{
    protected $fillable = ['business_id', 'name', 'rating', 'comment', 'is_approved'];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }
}
