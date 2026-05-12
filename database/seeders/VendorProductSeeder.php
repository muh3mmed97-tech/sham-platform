<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Vendor;
use App\Models\Product;

class VendorProductSeeder extends Seeder {
    public function run(): void {
        // إنشاء التاجر أولاً
        $vendor = Vendor::updateOrCreate(
            ['slug' => 'furat-store'],
            [
                'store_name' => 'متجر الفرات للمفروشات',
                'owner_name' => 'أبو شام',
                'phone' => '0930000000',
                'is_active' => true
            ]
        );

        // إنشاء المنتج المرتبط به
        Product::create([
            'name' => 'طقم كنب ملكي',
            'description' => 'خشب زان طبيعي، قماش مخمل ممتاز، صناعة يدوية فاخرة.',
            'price' => 12500000,
            'image' => 'sofa.jpg',
            'vendor_id' => $vendor->id,
            'attributes' => ['اللون' => 'كحلي']
        ]);
    }
}