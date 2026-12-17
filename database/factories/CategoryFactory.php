<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class CategoryFactory extends Factory {
    public function definition(): array { $n = fake()->unique()->words(2, true); return ['name'=>ucfirst($n),'slug'=>\Illuminate\Support\Str::slug($n),'description'=>fake()->sentence(),'is_active'=>true]; }
}
