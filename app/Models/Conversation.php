<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = ['user_one_id', 'user_two_id'];

    public static function findOrCreate($authId, $userId)
    {
        $userOne = min($authId, $userId);
        $userTwo = max($authId, $userId);

        return self::firstOrCreate([
            'user_one_id' => $userOne,
            'user_two_id' => $userTwo,
        ]);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function userOne()
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo()
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function getOtherUser($authId)
    {
        return $this->user_one_id == $authId
            ? $this->userTwo
            : $this->userOne;
    }
}
