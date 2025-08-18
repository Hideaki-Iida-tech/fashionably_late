<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 先にシーディングが実行されたcategoriesテーブルから全idを取得
        $ids = \App\Models\Category::pluck('id');
        // contactsテーブルのシーダーを35件実行。外部キーcategory_idはcategoriesテーブルのidの範囲内からランダムに作成
        Contact::factory()->count(35)->state(fn() => ['category_id' => $ids->random(),])->create();
    }
}
