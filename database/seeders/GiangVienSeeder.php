<?php

namespace Database\Seeders;

use App\Models\GiangVien;
use Illuminate\Database\Seeder;

class GiangVienSeeder extends Seeder
{
    /**
     * Nạp 20 giảng viên mẫu
     */
    public function run(): void
    {
        $giangViens = [
            ['GV001', 'Trần Minh Đức',     'ductm@hactech.edu.vn',              '0912345601', 1, 4],
            ['GV002', 'Lê Thị Thu Hà',     'haltt@hactech.edu.vn',              '0912345602', 2, 3],
            ['GV003', 'Phạm Quốc Huy',     'huypq@hactech.edu.vn',              '0912345603', 2, 2],
            ['GV004', 'Đỗ Thị Lan Anh',    'anhdtl@hactech.edu.vn',             '0912345604', 3, 3],
            ['GV005', 'Sử Nhiên Duy',      'su.nhien.duy89@hactech.edu.vn',     '0903001406', 3, 1],
            ['GV006', 'Dương Phú Tú',      'duong.phu.tu71@hactech.edu.vn',     '0991439121', 2, 4],
            ['GV007', 'Doãn Lam Lai',      'doan.lam.lai68@hactech.edu.vn',     '0956155612', 4, 1],
            ['GV008', 'La Khôi Nhiên',     'la.khoi.nhien39@hactech.edu.vn',    '0919723817', 2, 4],
            ['GV009', 'Hy Sương Hà',       'hy.suong.ha95@hactech.edu.vn',      '0900270284', 3, 3],
            ['GV010', 'Quách Bình Ngôn',   'quach.binh.ngon94@hactech.edu.vn',  '0953985467', 2, 3],
            ['GV011', 'Văn Thịnh Tú',      'van.thinh.tu53@hactech.edu.vn',     '0937870643', 3, 2],
            // Từ GV012 trở đi là dữ liệu mẫu, bạn sửa theo dữ liệu thật
            ['GV012', 'Nguyễn Văn Bình',   'binhnv@hactech.edu.vn',             '0912345612', 1, 2],
            ['GV013', 'Trần Thị Mai',      'maitt@hactech.edu.vn',              '0912345613', 2, 3],
            ['GV014', 'Lê Hoàng Nam',      'namlh@hactech.edu.vn',              '0912345614', 3, 4],
            ['GV015', 'Phạm Thị Hồng',     'hongpt@hactech.edu.vn',             '0912345615', 4, 2],
            ['GV016', 'Vũ Đình Khải',      'khaivd@hactech.edu.vn',             '0912345616', 1, 3],
            ['GV017', 'Hoàng Thị Ngọc',    'ngocht@hactech.edu.vn',             '0912345617', 2, 1],
            ['GV018', 'Bùi Quang Vinh',    'vinhbq@hactech.edu.vn',             '0912345618', 3, 2],
            ['GV019', 'Đặng Thị Thảo',     'thaodt@hactech.edu.vn',             '0912345619', 4, 3],
            ['GV020', 'Ngô Minh Tuấn',     'tuannm@hactech.edu.vn',             '0912345620', 1, 4],
        ];

        foreach ($giangViens as [$ma, $hoTen, $email, $sdt, $donViId, $bangCapId]) {
            GiangVien::updateOrCreate(
                ['ma_gv' => $ma],
                [
                    'ho_ten'        => $hoTen,
                    'email'         => $email,
                    'so_dien_thoai' => $sdt,
                    'donvi_id'      => $donViId,
                    'bangcap_id'    => $bangCapId,
                ]
            );
        }
    }
}