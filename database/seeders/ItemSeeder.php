<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Category;
use App\Models\Supplier;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
    ['item_code' => 'ITM-0001','name' => 'ボールペン','price' => 150,],
    ['item_code' => 'ITM-0002','name' => '消しゴム','price' => 100, 'supplier' => '株式会社b'],
    ['item_code' => 'ITM-0003', 'name' => '鉛筆', 'price' => 80, 'supplier' => '株式会社c'],
    ['item_code' => 'ITM-0004', 'name' => 'ノート', 'price' => 200],
    ['item_code' => 'ITM-0005', 'name' => '定規', 'price' => 150, 'supplier' => '株式会社b'],
    ['item_code' => 'ITM-0006', 'name' => 'はさみ', 'price' => 500, 'supplier' => '株式会社c'],
    ['item_code' => 'ITM-0007', 'name' => 'のり', 'price' => 120],
    ['item_code' => 'ITM-0008', 'name' => '付箋', 'price' => 250, 'supplier' => '株式会社b'],
    ['item_code' => 'ITM-0009', 'name' => '蛍光ペン', 'price' => 130, 'supplier' => '株式会社c'],
    ['item_code' => 'ITM-0010', 'name' => '修正テープ', 'price' => 300],
    ['item_code' => 'ITM-0011', 'name' => 'ホチキス', 'price' => 600, 'supplier' => '株式会社b'],
    ['item_code' => 'ITM-0012', 'name' => 'ホチキス針', 'price' => 100, 'supplier' => '株式会社c'],
    ['item_code' => 'ITM-0013', 'name' => 'クリップ', 'price' => 180],
    ['item_code' => 'ITM-0014', 'name' => '封筒', 'price' => 220, 'supplier' => '株式会社b'],
    ['item_code' => 'ITM-0015', 'name' => 'クリアファイル', 'price' => 100, 'supplier' => '株式会社c'],
    ['item_code' => 'ITM-0016', 'name' => 'シャープペンシル', 'price' => 350],
    ['item_code' => 'ITM-0017', 'name' => 'シャープペン芯', 'price' => 200, 'supplier' => '株式会社b'],
    ['item_code' => 'ITM-0018', 'name' => '色鉛筆セット', 'price' => 800, 'supplier' => '株式会社c'],
    ['item_code' => 'ITM-0019', 'name' => 'メモ帳', 'price' => 180],
    ['item_code' => 'ITM-0020', 'name' => 'セロハンテープ', 'price' => 250, 'supplier' => '株式会社b'],
    ['item_code' => 'ITM-0021', 'name' => 'コピー用紙', 'price' => 450, 'category' => 'OA用品', 'supplier' => '株式会社c'],
    ['item_code' => 'ITM-0022', 'name' => 'プリンター用インク', 'price' => 2800, 'category' => 'OA用品'],
    ['item_code' => 'ITM-0023', 'name' => 'ティッシュペーパー', 'price' => 180, 'category' => '日用品', 'supplier' => '株式会社b'],
    ['item_code' => 'ITM-0024', 'name' => '乾電池', 'price' => 400, 'category' => '日用品', 'supplier' => '株式会社c'],
    ['item_code' => 'ITM-0025', 'name' => 'ミネラルウォーター', 'price' => 120, 'category' => '食品'],
    ['item_code' => 'ITM-0026', 'name' => '緑茶', 'price' => 150, 'category' => '食品', 'supplier' => '株式会社b'],
    ['item_code' => 'ITM-0027', 'name' => 'ゴミ袋', 'price' => 300, 'category' => '清掃用品', 'supplier' => '株式会社c'],
    ['item_code' => 'ITM-0028', 'name' => '掃除用洗剤', 'price' => 350, 'category' => '清掃用品'],
];

        foreach ($items as $item) {
            // カテゴリを省略した既存の商品は文房具として扱う。
            $category = Category::where('name', $item['category'] ?? '文房具')->firstOrFail();
            // 仕入先を省略した商品は株式会社aとして扱う。
            $supplier = Supplier::where('name', $item['supplier'] ?? '株式会社a')->firstOrFail();
            Item::firstOrCreate(
                ['item_code' => $item['item_code']],
                [
                    'name' => $item['name'],
                    'category_id' => $category->id,
                    'supplier_id' => $supplier->id,
                    'price' => $item['price'],
                ]
            );
        }
    }
}
