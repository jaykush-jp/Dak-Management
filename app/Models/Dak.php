<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Dak extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'letter_from',
        'received_date',
        'letter_number',
        'reference_number',
        'subject',
        'priority_days',
        'deadline_date',
        'sent_to',
        'sender_details',
        'attachment',
        'user_id',
        'department_id',
        'status',
        'remark',
        'status_date',
        'assigned_by',
        'is_pulled_back',
    ];

    protected $attributes = [
        'priority_days' => 15,
    ];


    public function assignments()
    {
        return $this->hasMany(Dak_History::class);
    }

    public function currentUser()
    {
        return $this->belongsTo(User::class, 'current_user_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function histories()
    {
        return $this->hasMany(Dak_History::class, 'dak_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getRemainingDaysAttribute()
    {
        if (!$this->deadline_date) {
            return null;
        }

        return Carbon::today()->diffInDays($this->deadline_date, false);
    }
}
