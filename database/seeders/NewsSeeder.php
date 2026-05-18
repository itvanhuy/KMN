<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy ID CLB theo tên để tránh hardcode số
        $clbLaptrinh  = Club::where('name', 'CLB Lập trình')->value('id');
        $clbBongda    = Club::where('name', 'CLB Bóng đá')->value('id');
        $clbTienganh  = Club::where('name', 'CLB Tiếng Anh')->value('id');

        $newsItems = [
            [
                'club_id'      => $clbLaptrinh,
                'title'        => 'CLB Lập trình tổ chức Hackathon 2025',
                'content'      => 'CLB Lập trình trường Cao đẳng Đà Nẵng sẽ tổ chức cuộc thi Hackathon 2025 vào ngày 15/06/2025. Đây là cơ hội để các bạn sinh viên thể hiện tài năng lập trình và giải quyết các bài toán thực tế. Giải thưởng lên đến 10 triệu đồng.',
                'is_published' => true,
            ],
            [
                'club_id'      => $clbBongda,
                'title'        => 'Giải bóng đá sinh viên mùa hè 2025',
                'content'      => 'CLB Bóng đá thông báo tổ chức giải bóng đá sinh viên mùa hè 2025. Các đội đăng ký tham gia trước ngày 01/06/2025. Giải đấu diễn ra từ ngày 10-20/06/2025 tại sân vận động trường.',
                'is_published' => true,
            ],
            [
                'club_id'      => null,
                'title'        => 'Thông báo tuyển thành viên các CLB năm học 2025-2026',
                'content'      => 'Nhà trường thông báo các CLB đang mở đơn tuyển thành viên mới cho năm học 2025-2026. Sinh viên quan tâm vui lòng đăng ký trực tuyến trên hệ thống. Hạn đăng ký: 30/09/2025.',
                'is_published' => true,
            ],
            [
                'club_id'      => $clbTienganh,
                'title'        => 'CLB Tiếng Anh tổ chức English Speaking Club',
                'content'      => 'CLB Tiếng Anh tổ chức buổi English Speaking Club hàng tuần vào thứ 4 và thứ 6. Đây là cơ hội tuyệt vời để các bạn luyện tập kỹ năng nói tiếng Anh trong môi trường thân thiện.',
                'is_published' => true,
            ],
        ];

        foreach ($newsItems as $item) {
            News::create($item);
        }
    }
}
