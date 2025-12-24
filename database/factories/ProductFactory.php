<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $name = $this->faker->name;
        return [
            'name' => $name,
            'price' => random_int(1000,100000),
            'stock' => random_int(10,100),
            'description' => $this->faker->paragraph(random_int(1,10)),
            'detail' => $this->faker->paragraph(random_int(10,100)),
            'slug' => Str::slug($name),
            'discount' => random_int(0,80),
            'category_id' => Category::all()->random()->id,
            'brand_id' => Brand::all()->random()->id,
            'region_id' => Region::all()->random()->id,
            'product_code' => uniqid(),
        ];
    }
}
