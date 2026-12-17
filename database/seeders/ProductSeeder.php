<?php
namespace Database\Seeders;
use App\Models\{Category, Product, ProductVariant};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
class ProductSeeder extends Seeder {
    public function run(): void {
        $products = [
            ['category'=>'Clothing','name'=>'Soft Cotton Baby Romper Set','description'=>'Organic cotton 3-piece romper set','price'=>1299,'compare_price'=>1699,'age_group'=>'0-6M','colors'=>'Pink,Blue,White','stock'=>45,'featured'=>true],
            ['category'=>'Clothing','name'=>'Baby Winter Fleece Jacket','description'=>'Warm fleece jacket with hood','price'=>1899,'compare_price'=>2499,'age_group'=>'6-12M','colors'=>'Grey,Pink','stock'=>30,'featured'=>false],
            ['category'=>'Clothing','name'=>'Newborn Baby Sleep Suit (Pack of 3)','description'=>'Breathable footed sleep suits','price'=>1599,'compare_price'=>1999,'age_group'=>'0-3M','colors'=>'Yellow,Mint','stock'=>60,'featured'=>false],
            ['category'=>'Clothing','name'=>'Baby Cotton Onesie - 5 Pack','description'=>'Everyday soft cotton onesies','price'=>999,'compare_price'=>1399,'age_group'=>'3-6M','colors'=>'Multi','stock'=>80,'featured'=>false],
            ['category'=>'Toys','name'=>'Wooden Rattle & Teether Set','description'=>'BPA-free wooden rattle and teether','price'=>749,'compare_price'=>999,'age_group'=>'0-12M','colors'=>'Natural','stock'=>50,'featured'=>true],
            ['category'=>'Toys','name'=>'Soft Plush Teddy Bear 40cm','description'=>'Huggable washable plush teddy','price'=>1199,'compare_price'=>1599,'age_group'=>'0-24M','colors'=>'Brown,Pink','stock'=>40,'featured'=>false],
            ['category'=>'Toys','name'=>'Musical Baby Mobile','description'=>'Crib mobile with lullabies','price'=>2499,'compare_price'=>3299,'age_group'=>'0-6M','colors'=>'Pastel','stock'=>25,'featured'=>false],
            ['category'=>'Toys','name'=>'Stacking Rings Toy','description'=>'Colourful stacking rings for motor skills','price'=>649,'compare_price'=>899,'age_group'=>'6-18M','colors'=>'Multi','stock'=>70,'featured'=>false],
            ['category'=>'Feeding','name'=>'Anti-Colic Baby Feeding Bottle 240ml','description'=>'Anti-colic bottle, BPA-free','price'=>899,'compare_price'=>1199,'age_group'=>'0-12M','colors'=>'Blue,Pink','stock'=>90,'featured'=>true],
            ['category'=>'Feeding','name'=>'Silicone Baby Bib Set (Pack of 4)','description'=>'Waterproof silicone bibs with pocket','price'=>699,'compare_price'=>999,'age_group'=>'6-24M','colors'=>'Mint,Peach','stock'=>65,'featured'=>false],
            ['category'=>'Feeding','name'=>'Baby Feeding Bowl & Spoon Set','description'=>'Suction bowl with soft spoon','price'=>799,'compare_price'=>1099,'age_group'=>'6-24M','colors'=>'Green,Blue','stock'=>55,'featured'=>false],
            ['category'=>'Skincare','name'=>'Baby Gentle Lotion 200ml','description'=>'Hypoallergenic moisturising lotion','price'=>599,'compare_price'=>799,'age_group'=>'0-24M','colors'=>'—','stock'=>100,'featured'=>true],
            ['category'=>'Skincare','name'=>'Baby Massage Oil 100ml','description'=>'Cold-pressed coconut & almond oil','price'=>549,'compare_price'=>749,'age_group'=>'0-24M','colors'=>'—','stock'=>85,'featured'=>false],
            ['category'=>'Skincare','name'=>'Baby Soap Bar - Gentle (Pack of 3)','description'=>'pH-balanced baby soap','price'=>449,'compare_price'=>599,'age_group'=>'0-24M','colors'=>'—','stock'=>120,'featured'=>false],
            ['category'=>'Diapers','name'=>'Baby Diapers Medium - 40 Pack','description'=>'Leak-proof, breathable diapers','price'=>1499,'compare_price'=>1899,'age_group'=>'6-12M','colors'=>'—','stock'=>150,'featured'=>true],
            ['category'=>'Diapers','name'=>'Baby Wet Wipes - 80 Sheets (Pack of 3)','description'=>'Alcohol-free gentle wipes','price'=>699,'compare_price'=>899,'age_group'=>'0-24M','colors'=>'—','stock'=>200,'featured'=>false],
            ['category'=>'Essentials','name'=>'Baby Carry Cot / Bassinet','description'=>'Portable carry cot with mosquito net','price'=>3499,'compare_price'=>4499,'age_group'=>'0-6M','colors'=>'Grey,Pink','stock'=>20,'featured'=>true],
            ['category'=>'Essentials','name'=>'Baby Blanket - Soft Fleece','description'=>'Ultra-soft fleece blanket 100x75cm','price'=>1099,'compare_price'=>1499,'age_group'=>'0-24M','colors'=>'Mint,Pink,Blue','stock'=>48,'featured'=>false],
            ['category'=>'Essentials','name'=>'Baby Bath Tub with Support','description'=>'Non-slip baby bath tub','price'=>1799,'compare_price'=>2299,'age_group'=>'0-12M','colors'=>'Blue','stock'=>35,'featured'=>false],
        ];
        foreach ($products as $i => $p) {
            $category = Category::where('name', $p['category'])->firstOrFail();
            $product = Product::create(['category_id'=>$category->id,'name'=>$p['name'],'slug'=>Str::slug($p['name']),'description'=>$p['description'],'short_description'=>$p['description'],'price'=>$p['price'],'compare_price'=>$p['compare_price'],'sku'=>'BB-'.str_pad($i+1,4,'0',STR_PAD_LEFT),'brand'=>'Baby Bloom','stock'=>$p['stock'],'is_featured'=>$p['featured'],'age_group'=>$p['age_group']]);
            $product->images()->create(['path'=>'products/'.$product->slug.'.jpg','is_primary'=>true]);
            foreach (explode(',', $p['colors']) as $color) {
                if (trim($color) === '—') continue;
                foreach (['0-3M','3-6M','6-12M'] as $size) {
                    if ($p['category'] === 'Clothing') ProductVariant::create(['product_id'=>$product->id,'size'=>$size,'color'=>trim($color),'price'=>$p['price'],'stock'=>max(0, (int)($p['stock']/9))]);
                }
                if ($p['category'] !== 'Clothing') { ProductVariant::create(['product_id'=>$product->id,'color'=>trim($color),'price'=>$p['price'],'stock'=>$p['stock']]); break; }
            }
        }
    }
}
