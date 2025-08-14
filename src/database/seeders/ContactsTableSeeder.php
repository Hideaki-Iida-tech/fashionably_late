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
        //
        $ids = \App\Models\Category::pluck('id');
        Contact::factory()->count(35)->state(fn() => ['category_id' => $ids->random(),])->create();
    }
}
