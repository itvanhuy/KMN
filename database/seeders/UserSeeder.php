<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roleAdmin   = Role::where('name', 'admin')->value('id');
        $roleStudent = Role::where('name', 'student')->value('id');

        // ── Admin ─────────────────────────────────────────────────────────────
        User::create([
            'name'    => 'Admin',
            'email'   => 'admin@clb.edu.vn',
            'password'=> Hash::make('password'),
            'role_id' => $roleAdmin,
        ]);

        // ── Sinh viên demo ────────────────────────────────────────────────────
        $student = User::create([
            'name'    => 'Nguyễn Văn An',
            'email'   => 'student@clb.edu.vn',
            'password'=> Hash::make('password'),
            'role_id' => $roleStudent,
        ]);

        $student->profile()->create([
            'student_id' => 'SV001',
            'phone'      => '0901234567',
        ]);
    }
}
