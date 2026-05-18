<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Thứ tự chạy theo quan hệ khoá ngoại:
     *   1. RoleSeeder      → tạo roles (phải có trước users)
     *   2. UserSeeder      → tạo users + user_profiles
     *   3. ClubSeeder      → tạo clubs
     *   4. NewsSeeder      → tạo news (phụ thuộc clubs)
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            ClubSeeder::class,
            NewsSeeder::class,
        ]);
    }
}
