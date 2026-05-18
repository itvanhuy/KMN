<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'category', 'description', 'image',
        'president', 'advisor', 'email', 'phone', 'member_count', 'is_active',
        'president_user_id', 'vice_president_user_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'the_thao' => 'Thể thao',
            'hoc_thuat' => 'Học thuật',
            'nghe_thuat' => 'Nghệ thuật',
            default => 'Khác',
        };
    }

    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'the_thao' => 'success',
            'hoc_thuat' => 'primary',
            'nghe_thuat' => 'warning',
            default => 'secondary',
        };
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function members()
    {
        return $this->hasMany(ClubMember::class);
    }

    public function news()
    {
        return $this->hasMany(News::class);
    }


    /** Tài khoản chủ nhiệm được cấp */
    public function presidentUser()
    {
        return $this->belongsTo(User::class, 'president_user_id');
    }

    /** Tài khoản phó chủ nhiệm được cấp */
    public function vicePresidentUser()
    {
        return $this->belongsTo(User::class, 'vice_president_user_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        if ($category) {
            return $query->where('category', $category);
        }
        return $query;
    }

    /**
     * Số thành viên thực tế từ bảng club_members.
     * Ghi đè cột member_count tĩnh.
     */
    public function getMemberCountAttribute(): int
    {
        // withCount('members') tạo ra members_count — dùng nó nếu có (tránh N+1)
        if (isset($this->attributes['members_count'])) {
            return (int) $this->attributes['members_count'];
        }
        // Nếu đã eager load members thì dùng count() trực tiếp
        if ($this->relationLoaded('members')) {
            return $this->members->count();
        }
        return $this->members()->count();
    }
}
