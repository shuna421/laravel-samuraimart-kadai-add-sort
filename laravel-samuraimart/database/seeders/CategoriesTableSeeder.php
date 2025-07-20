<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\MajorCategory;

class CategoriesTableSeeder extends Seeder
{
    public function run()
    {
        // 先に major_categories を登録
        $major_category_names = [
            '本', 'コンピュータ', 'ディスプレイ'
        ];

        $major_category_ids = [];

        foreach ($major_category_names as $name) {
            $major_category = MajorCategory::create([
                'name' => $name,
                'description' => $name,
            ]);
            $major_category_ids[$name] = $major_category->id;
        }

        // 紐付け用カテゴリ
        $categories = [
            '本' => [
                'ビジネス', '文学・評論', '人文・思想', 'スポーツ',
                'コンピュータ・IT', '資格・検定・就職', '絵本・児童書', '写真集',
                'ゲーム攻略本', '雑誌', 'アート・デザイン', 'ノンフィクション'
            ],
            'コンピュータ' => ['ノートPC', 'デスクトップPC', 'タブレット'],
            'ディスプレイ' => ['19~20インチ', 'デスクトップPC', 'タブレット'],
        ];

        foreach ($categories as $major_name => $category_list) {
            foreach ($category_list as $category_name) {
                Category::create([
                    'name' => $category_name,
                    'description' => $category_name,
                    'major_category_id' => $major_category_ids[$major_name],
                ]);
            }
        }
    }
}