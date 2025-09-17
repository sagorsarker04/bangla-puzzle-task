<?php

namespace Database\Factories;

use App\Models\Subcategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->sentence;
        $subcategory = Subcategory::inRandomOrder()->first();
        if (!$subcategory) {
            $subcategory = Subcategory::factory()->create();
        }

        return [
            'subcategory_id' => $subcategory->id,
            'name' => $name,
            'description' => $this->faker->paragraph,
            'image' => 'products/default.png',
            'old_price' => $this->faker->randomFloat(2, 100, 1000),
            'new_price' => $this->faker->randomFloat(2, 80, 900),
            'slug' => Str::slug($name),
        ];
    }
}
