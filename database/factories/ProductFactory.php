<?php
namespace Database\Factories;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
class ProductFactory extends Factory {
    public function definition(): array {
        $name = fake()->words(3, true);
        return ['category_id'=>Category::factory(),'name'=>ucfirst($name),'slug'=>\Illuminate\Support\Str::slug($name),'description'=>fake()->paragraph(),'price'=>fake()->numberBetween(300,4000),'compare_price'=>fake()->numberBetween(4000,5000),'sku'=>'BB-'.fake()->unique()->numerify('####'),'brand'=>'Baby Bloom','stock'=>fake()->numberBetween(0,100),'is_featured'=>false,'is_active'=>true,'age_group'=>'0-12M'];
    }
}
