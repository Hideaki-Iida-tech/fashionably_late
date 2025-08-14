<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Contact;

class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */

    protected $model = Contact::class;
    public function definition()
    {


        $tel = preg_replace('/\D+/', '', $this->faker->phoneNumber());
        $address = $this->faker->address();
        $address = preg_replace('/\s+/', ' ', $address);

        return [

            'category_id' => '',
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'gender' => $this->faker->numberBetween(1, 3),
            'email' => $this->faker->safeEmail(),
            'tel' => $tel,
            'address' => $address,
            'building' => $this->faker->optional()->secondaryAddress(),
            'detail' => $this->faker->sentence(),
        ];
    }
}
