<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $table = 'reports';
    protected $fillable = [
        'reporter_id',
        'reported_user_id',
        'profile_id',
        'reason',
        'status',
        'handled_by',
        'handled_at'
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reportedUser()
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}
