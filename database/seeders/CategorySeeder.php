<?php
namespace Database\Seeders;
use App\Models\Category;
use Illuminate\Database\Seeder;
class CategorySeeder extends Seeder {
    public function run(): void {
        foreach (['Clothing'=>'Soft cotton rompers, sets & sleepwear','Toys'=>'Safe, age-appropriate toys','Feeding'=>'Bottles, bibs & feeding sets','Skincare'=>'Gentle baby lotions, oils & soap','Diapers'=>'Diapers & wipes','Essentials'=>'Bedding, carriers & everyday essentials'] as $name => $desc) {
            Category::create(['name'=>$name,'description'=>$desc]);
        }
    }
}
