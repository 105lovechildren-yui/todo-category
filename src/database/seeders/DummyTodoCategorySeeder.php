<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Todo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DummyTodoCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categoryNames = [
            '仕事',
            '勉強',
            '家事',
            '買い物',
            '趣味',
        ];

        $categories = collect($categoryNames)->map(function ($name) {
            return Category::firstOrCreate(['name' => $name]);
        })->values();

        $todoContents = [
            'メールを確認する',
            'Laravelを30分学習する',
            '部屋を掃除する',
            '牛乳を買う',
            '読書をする',
        ];

        foreach ($todoContents as $index => $content) {
            $attributes = [];

            if (Schema::hasColumn('todos', 'category_id')) {
                $attributes['category_id'] = optional($categories->get($index))->id;
            }

            Todo::updateOrCreate(
                ['content' => $content],
                $attributes
            );
        }
    }
}
