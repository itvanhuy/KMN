<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Vai trò trong hệ thống.
 *
 * Quan hệ: roles 1──N users
 */
class Role extends Model
{
    protected $fillable = ['name', 'label', 'description'];

    // Hằng số để dùng trong code thay vì hardcode string
    const STUDENT        = 'student';
    const ADMIN          = 'admin';
    const PRESIDENT      = 'president';
    const VICE_PRESIDENT = 'vice_president';

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
