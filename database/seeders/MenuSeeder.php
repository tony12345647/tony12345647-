<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * 塞入常規壽司菜單。
     */
    public function run(): void
    {
        $menu = [
            ['name' => '鮭魚壽司', 'price' => 40],
            ['name' => '鮪魚壽司', 'price' => 40],
            ['name' => '鮪魚大腹', 'price' => 90],
            ['name' => '玉子燒',   'price' => 30],
            ['name' => '蝦壽司',   'price' => 50],
            ['name' => '鰻魚壽司', 'price' => 80],
            ['name' => '花枝壽司', 'price' => 40],
            ['name' => '甜蝦壽司', 'price' => 60],
            ['name' => '味噌湯',   'price' => 30],
            ['name' => '茶碗蒸',   'price' => 50],
        ];

        foreach ($menu as $m) {
            Menu::create($m + ['quantity' => 999]); // quantity 當庫存，先給 999
        }
    }
}
