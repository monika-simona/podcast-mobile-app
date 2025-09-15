<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Podcast extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description', 
        'user_id',
        'cover_image'
    ];

    protected $appends = ['cover_image_url'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function episodes(){
        return $this->hasMany(Episode::class);
    }

    // Accessor za cover
    public function getCoverImageUrlAttribute() {
        if ($this->cover_image) {
            // Ako postoji uploadovana slika
            return Storage::url($this->cover_image); // ovo vraća /storage/covers/...
        }

        // Default cover slika
        return asset('storage/images/default-cover.png'); 
    }
}
