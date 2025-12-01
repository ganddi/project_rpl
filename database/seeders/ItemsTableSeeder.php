<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      DB::table('items')->insert([
            [
                'id' => 1,
                'name' => 'Tenda Double Layer 4 Orang',
                'description' => 'Tenda berkualitas tinggi untuk 4 orang, tahan air.',
                'price_per_day' => 50000.00,
                'image_url' => 'https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full/catalog-image/108/MTA-173774493/no_brand_tenda_double_layer_4-5_orang_compass_camping_outdoor_waterproof_full02_mto4bya6.jpg',
                'created_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Kompor Portable',
                'description' => 'Kompor Potable Merek Niko',
                'price_per_day' => 20000.00,
                'image_url' => 'https://image.utamamega.co.id/s3/productimages/webp/co4584/p51997/w600-h600/908f8cdd-c746-4b28-9d5d-daba3c7861ff.jpg',
                'created_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Sleeping Bag',
                'description' => 'Markicabs - Saree Sleeping Bag Thermal',
                'price_per_day' => 20000.00,
                'image_url' => 'https://down-id.img.susercontent.com/file/id-11134207-7ras8-m3nxrjf0kctq63@resize_w900_nl.webp',
                'created_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'Cooking Set',
                'description' => 'Alat masak camping',
                'price_per_day' => 15000.00,
                'image_url' => 'https://down-id.img.susercontent.com/file/id-11134207-7r98p-lyhv445stfc85b.webp',
                'created_at' => now(),
            ],
            [
                'id' => 5,
                'name' => 'Tas Gunung / Carrier',
                'description' => 'Tas Gunung / Carrier Atmos 60 Liter Arei Outdoorgear',
                'price_per_day' => 45000.00,
                'image_url' => 'https://p19-images-sign-sg.tokopedia-static.net/tos-alisg-i-aphluv4xwc-sg/bc8c533a4acf434a977ae61159d464e8~tplv-aphluv4xwc-white-pad-v1:1600:1600.jpeg?lk3s=0ccea506&x-expires=1764609108&x-signature=urW1ZIuJ4aaM4iy8AEck%2BjP%2BL%2Bg%3D&x-signature-webp=mVZLsOe68hc0eEb%2FKXFm6imEvC4%3D',
                'created_at' => now(),
            ],
            [
                'id' => 6,
                'name' => 'Portable Gas Canister',
                'description' => 'Hike n Run Portable Gas Canister Camping Hiking Terisi 110gr',
                'price_per_day' => 7000.00,
                'image_url' => 'https://down-id.img.susercontent.com/file/sg-11134201-8257s-mg66wxjxpcekfa@resize_w900_nl.webp',
                'created_at' => now(),
            ],
        ]);
    }
}
