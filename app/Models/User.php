<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\SupportMessage;

#[Fillable(
    [
        'name',
        'email',
        'password',
        'role',
        'birth_date',
        'is_blocked',
        'blocked_until',
        'email_verified_at',
        'is_admin',
        ])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * @return User|HasOne
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->is_admin;
    }

    /**
     * @return BelongsToMany
     */
    public function favoriteProfiles()
    {
        return $this->belongsToMany(Profile::class, 'favorites')
            ->withTimestamps();
    }

    /**
     * @return User|HasMany
     */
    public function supportMessages()
    {
        return $this->hasMany(SupportMessage::class);
    }

    /**
     * @return BelongsToMany
     */
    public function blockedUsers()
    {
        return $this->belongsToMany(
            User::class,
            'user_blocks',
            'blocker_id',
            'blocked_id'
        );
    }

    /**
     * @param $userId
     * @return bool
     */
    public function hasBlocked($userId): bool
    {
        return $this->blockedUsers()->where('blocked_id', $userId)->exists();
    }

    /**
     * @param $userId
     * @return bool
     */
    public function isBlockedWith($userId): bool
    {
        return \App\Models\UserBlock::where(function ($q) use ($userId) {
            $q->where('blocker_id', $this->id)
                ->where('blocked_id', $userId);
        })->orWhere(function ($q) use ($userId) {
            $q->where('blocker_id', $userId)
                ->where('blocked_id', $this->id);
        })->exists();
    }
}
