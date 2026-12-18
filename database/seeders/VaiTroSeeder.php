<?php

namespace Database\Seeders;

use App\Models\VaiTro;
use Illuminate\Database\Seeder;

class VaiTroSeeder extends Seeder
{
    /**
     * Tạo các vai trò
     */
    public function run(): void
    {
        $vaiTros = [
            ['ma_vai_tro' => 'admin',      'ten_vai_tro' => 'Quản trị viên'],
            ['ma_vai_tro' => 'giang_vien', 'ten_vai_tro' => 'Giảng viên'],
        ];

        foreach ($vaiTros as $vaiTro) {
            VaiTro::create($vaiTro);
        }
    }
}