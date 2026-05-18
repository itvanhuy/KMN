<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name'        => 'student',
                'label'       => 'Sinh viên',
                'description' => 'Sinh viên – có thể xem CLB, gửi đơn đăng ký và theo dõi trạng thái đơn.',
            ],
            [
                'name'        => 'admin',
                'label'       => 'Quản trị viên',
                'description' => 'Admin – toàn quyền quản lý CLB, đơn đăng ký, thành viên và tin tức.',
            ],
            [
                'name'        => 'president',
                'label'       => 'Chủ nhiệm CLB',
                'description' => 'Chủ nhiệm – duyệt/từ chối đơn đăng ký và quản lý phó chủ nhiệm của CLB mình.',
            ],
            [
                'name'        => 'vice_president',
                'label'       => 'Phó chủ nhiệm CLB',
                'description' => 'Phó chủ nhiệm – hỗ trợ chủ nhiệm duyệt đơn đăng ký của CLB.',
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}
