<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Chỉ chứa các cột thuộc bảng users.
     * Thông tin cá nhân (student_id, phone, avatar, ...) nằm ở UserProfile.
     */
    protected $fillable = [
        'name', 'email', 'password', 'role_id', 'club_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Role helpers ──────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role->name === Role::ADMIN;
    }

    public function isPresident(): bool
    {
        return $this->role->name === Role::PRESIDENT;
    }

    public function isVicePresident(): bool
    {
        return $this->role->name === Role::VICE_PRESIDENT;
    }

    public function isStudent(): bool
    {
        return $this->role->name === Role::STUDENT;
    }

    /** Chủ nhiệm hoặc phó chủ nhiệm đều có quyền duyệt đơn */
    public function canReviewRegistrations(): bool
    {
        return in_array($this->role->name, [Role::PRESIDENT, Role::VICE_PRESIDENT]);
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    /** Vai trò (N-1) */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /** Thông tin cá nhân (1-1) */
    public function profile()
    {
        return $this->hasOne(UserProfile::class);
    }

    /** CLB mà tài khoản này quản lý (chủ nhiệm hoặc phó chủ nhiệm) */
    public function managedClub()
    {
        return $this->belongsTo(Club::class, 'club_id');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function clubMembers()
    {
        return $this->hasMany(ClubMember::class);
    }
}
