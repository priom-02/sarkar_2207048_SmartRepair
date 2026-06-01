<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_type',
        'description',
        'status',
        'cost',
        'location',
        'phone',
        'scheduled_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    /**
     * Get the user that owns the service request.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the photos for this service request.
     */
    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    /**
     * Get the reviews for this service request.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
