<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_request_id',
        'photo_path',
        'title',
        'description',
    ];

    /**
     * Get the user that owns the photo.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the service request this photo belongs to.
     */
    public function serviceRequest()
    {
        return $this->belongsTo(ServiceRequest::class);
    }
}
