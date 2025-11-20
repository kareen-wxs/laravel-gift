<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $samples = [
            ['name' => 'Стильная кружка', 'price' => 499.00, 'image_url' => '/images/p1.jpg', 'slug' => 'mug-1'],
            ['name' => 'Футболка с логотипом', 'price' => 1299.00, 'image_url' => '/images/p2.jpg', 'slug' => 'tshirt-1'],
            ['name' => 'Набор стикеров', 'price' => 199.00, 'image_url' => '/images/p3.jpg', 'slug' => 'stickers-1'],
        ];


        $ids = [];
        foreach ($samples as $s) {
            // Use slug to avoid duplicate entries when seeder is run multiple times
            $p = Product::updateOrCreate([
                'slug' => $s['slug']
            ], $s);
            $ids[] = $p->id;
        }

        // Create admin user if not exists
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                // Use Hash::make to be explicit about hashing
                'password' => \Illuminate\Support\Facades\Hash::make('secret')
            ]);
        }

        // Save product ids for gift settings as JSON array
        Setting::set('gift_product_ids', json_encode($ids));
    }
}
