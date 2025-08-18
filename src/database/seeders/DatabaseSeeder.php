<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        // categoriesテーブル用のシーダ→contactsテーブルシーダの順に呼出(外部ファイルの関係上)
        $this->call(CategoriesTableSeeder::class);
        $this->call(ContactsTableSeeder::class);
    }
}
