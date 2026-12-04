<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Kursus extends Model
{
    protected $table = 'courses';

    protected $fillable = [
        'name',
        'category',
        'description',
        'instructor',
        'level',
        'duration',
        'price',
        'image_path',
    ];

    public function activityPhotos(): HasMany
    {
        return $this->hasMany(FotoKegiatanKursus::class, 'course_id')->latest('id');
    }

    public function imageUrl(): string
    {
        return $this->image_path
            ? asset('images/unggahan-kursus/'.$this->image_path)
            : asset('images/kursus/'.$this->instrumentImage().'.webp');
    }

    public function instrumentImage(): string
    {
        $name = Str::slug($this->name);
        $category = Str::slug($this->category);

        return match (true) {
            Str::contains($name, ['gitar-elektrik', 'gitar-listrik', 'electric-guitar']) => 'gitar-elektrik',
            Str::contains($name, ['gitar-akustik', 'acoustic-guitar']) => 'gitar-akustik',
            $category === 'perkusi' || preg_match('/\bdrum\b/', $name) === 1 => 'drum',
            $category === 'bass' || preg_match('/\bbass\b/', $name) === 1 => 'bass',
            $category === 'gesek' || preg_match('/\b(biola|violin)\b/', $name) === 1 => 'biola',
            $category === 'keyboard' || preg_match('/\bkeyboard\b/', $name) === 1 => 'keyboard',
            $category === 'piano' || preg_match('/\bpiano\b/', $name) === 1 => 'piano',
            $category === 'gitar' => 'gitar-akustik',
            default => 'musik',
        };
    }
}
