<?php

namespace Database\Seeders;

use App\Models\CartItem;
use App\Models\Media;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory(3)->create();
        $users->each(fn (User $user) => $user->assignRole('user'));

        if (app()->environment(['local', 'testing'])) {
            $admin = User::factory()->create([
                'name' => 'Administrateur de démonstration',
                'email' => 'admin@cultpeak.test',
                'password' => 'password',
            ]);
            $admin->assignRole('admin');
        }
        $media = collect([
            Media::factory()->create(['external_id' => '101', 'api_source' => 'tmdb', 'type' => 'movie', 'title' => 'Film démonstration']),
            Media::factory()->create(['external_id' => '202', 'api_source' => 'tmdb', 'type' => 'tv_show', 'title' => 'Série démonstration']),
            Media::factory()->create(['external_id' => '303', 'api_source' => 'musicbrainz', 'type' => 'album', 'title' => 'Album démonstration']),
        ]);
        $products = collect([
            Product::factory()->create(['media_id' => $media[0]->id, 'format' => 'bluray', 'name' => 'Blu-ray démonstration']),
            Product::factory()->create(['media_id' => $media[1]->id, 'format' => 'bluray', 'name' => 'Blu-ray série démonstration']),
            Product::factory()->create(['media_id' => $media[2]->id, 'format' => 'vinyl', 'name' => 'Vinyle démonstration']),
        ]);
        $reviews = collect([
            $users[0]->reviews()->create(['media_id' => $media[0]->id, 'rating' => 5, 'content' => 'Très bon']),
            $users[1]->reviews()->create(['media_id' => $media[1]->id, 'rating' => 4, 'content' => 'À découvrir']),
        ]);
        $reviews[0]->likes()->attach($users[1]->id, ['created_at' => now()]);
        $users[2]->reviewReports()->create(['review_id' => $reviews[0]->id, 'reason' => 'Contenu à vérifier', 'status' => 'pending']);
        $cart = $users[0]->cart()->create([]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $products[0]->id, 'quantity' => 2]);
        $order = $users[1]->orders()->create(['total' => 29.98, 'status' => 'confirmed']);
        OrderItem::create(['order_id' => $order->id, 'product_id' => $products[1]->id, 'quantity' => 1, 'unit_price' => 29.98]);
    }
}
