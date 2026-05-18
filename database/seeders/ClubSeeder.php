<?php

namespace Database\Seeders;

use App\Models\Club;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        $clubs = [
            [
                'name'        => 'CLB Bóng đá',
                'category'    => 'the_thao',
                'description' => 'Câu lạc bộ bóng đá trường Cao đẳng Đà Nẵng – nơi hội tụ những đam mê với trái bóng tròn. CLB tổ chức tập luyện hàng tuần và tham gia các giải đấu trong và ngoài trường.',
                'president'   => 'Trần Văn Bình',
                'advisor'     => 'Thầy Nguyễn Minh Tuấn',
                'email'       => 'bongda@clb.edu.vn',
                'phone'       => '0901111111',
            ],
            [
                'name'        => 'CLB Cầu lông',
                'category'    => 'the_thao',
                'description' => 'CLB Cầu lông với các hoạt động tập luyện thường xuyên, giao lưu với các trường bạn và tổ chức giải đấu nội bộ hàng tháng.',
                'president'   => 'Lê Thị Hoa',
                'advisor'     => 'Cô Phạm Thị Lan',
                'email'       => 'caulong@clb.edu.vn',
                'phone'       => '0902222222',
            ],
            [
                'name'        => 'CLB Lập trình',
                'category'    => 'hoc_thuat',
                'description' => 'CLB Lập trình – nơi các bạn sinh viên CNTT cùng nhau học hỏi, chia sẻ kiến thức về lập trình web, mobile, AI và tham gia các cuộc thi hackathon.',
                'president'   => 'Phạm Quốc Hùng',
                'advisor'     => 'Thầy Lê Văn Dũng',
                'email'       => 'laptrinh@clb.edu.vn',
                'phone'       => '0903333333',
            ],
            [
                'name'        => 'CLB Tiếng Anh',
                'category'    => 'hoc_thuat',
                'description' => 'CLB Tiếng Anh tổ chức các buổi giao lưu, thảo luận bằng tiếng Anh, luyện thi IELTS/TOEIC và các hoạt động văn hóa quốc tế.',
                'president'   => 'Nguyễn Thị Mai',
                'advisor'     => 'Cô Trần Thị Thu',
                'email'       => 'tienganh@clb.edu.vn',
                'phone'       => '0904444444',
            ],
            [
                'name'        => 'CLB Âm nhạc',
                'category'    => 'nghe_thuat',
                'description' => 'CLB Âm nhạc quy tụ những tài năng âm nhạc của trường. Chúng tôi tổ chức các buổi biểu diễn, tập luyện nhạc cụ và tham gia các sự kiện văn nghệ.',
                'president'   => 'Võ Thị Linh',
                'advisor'     => 'Thầy Đặng Văn Khoa',
                'email'       => 'amnhac@clb.edu.vn',
                'phone'       => '0905555555',
            ],
            [
                'name'        => 'CLB Nhiếp ảnh',
                'category'    => 'nghe_thuat',
                'description' => 'CLB Nhiếp ảnh – nơi các bạn yêu thích nhiếp ảnh cùng nhau khám phá nghệ thuật qua ống kính. Tổ chức các chuyến đi thực tế và triển lãm ảnh.',
                'president'   => 'Hoàng Văn Nam',
                'advisor'     => 'Cô Nguyễn Thị Hương',
                'email'       => 'nhiepảnh@clb.edu.vn',
                'phone'       => '0906666666',
            ],
        ];

        foreach ($clubs as $data) {
            $data['slug'] = Str::slug($data['name']);
            Club::create($data);
        }
    }
}
