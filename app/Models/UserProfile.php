<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Thông tin cá nhân của sinh viên – tách khỏi bảng users.
 *
 * Quan hệ: users 1──1 user_profiles
 */
class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'student_id',
        'phone',
        'avatar',
        'date_of_birth',
        'class_name',
        'department',
        'address',
        'bio',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
