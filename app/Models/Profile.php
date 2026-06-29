<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'profiles';
    protected $fillable = [
        'user_id',
        'status',
        'reason',
        'rejection_reason',
        'rejected_by',
        'rejected_at',
        'last_edited_at',
        'gender',
        'is_active',
        'weight',
        'height',
        'children',
        'language',
        'material',
        'country',
        'town',
        'telegram',
        'ok',
        'vk',
        'website'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public function mainPhoto()
    {
        return $this->hasOne(Photo::class)->where('is_main', true);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')
            ->withTimestamps();
    }
}
