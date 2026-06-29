<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    protected $table = 'photos';
    protected $fillable = [
        'path',
        'is_main',
        'profile_id',
        ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    protected static function booted()
    {
        static::deleting(function ($photo) {
            // не удаляем фото-заглушку
            // учитываем только имя файла
            if (basename($photo->path) === 'avatar.png') {
                return;
            }

            Storage::disk('public')->delete($photo->path);
        });
    }
}
