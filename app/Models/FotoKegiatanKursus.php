<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoKegiatanKursus extends Model
{
    protected $table = 'course_activity_photos';

    protected $fillable = ['image_path'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Kursus::class, 'course_id');
    }

    public function imageUrl(): string
    {
        return asset('images/unggahan-kursus/'.$this->image_path);
    }
}
