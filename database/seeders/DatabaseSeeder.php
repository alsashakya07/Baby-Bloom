<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        $this->call([CategorySeeder::class, ProductSeeder::class]);
        \App\Models\User::factory()->create(['name'=>'Admin','email'=>'admin@babybloom.com.np','password'=>bcrypt('password'),'is_admin'=>true]);
        \App\Models\User::factory()->create(['name'=>'Alsa','email'=>'alsa@example.com','password'=>bcrypt('password')]);
        \App\Models\Coupon::create(['code'=>'BLOOM10','type'=>'percent','value'=>10,'min_order'=>1000,'max_discount'=>500,'expires_at'=>now()->addMonths(3)]);
        \App\Models\Banner::create(['title'=>'Everything Your Baby Needs','subtitle'=>'Up to 30% off baby essentials','image'=>'banners/hero.jpg','button_text'=>'Shop Now','link_url'=>'/products']);
    }
}
