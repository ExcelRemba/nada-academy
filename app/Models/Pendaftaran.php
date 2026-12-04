<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftaran extends Model
{
    protected $table = 'registrations';

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Peserta::class, 'participant_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Kursus::class, 'course_id');
    }
}
