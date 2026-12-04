<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Media;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ShopCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $permission = Permission::findOrCreate('manage-products', 'web');
        Permission::findOrCreate('admin.access', 'web');
        $role = Role::findOrCreate('admin', 'web');
        $role->givePermissionTo([$permission, 'admin.access']);
        $admin = User::factory()->create();
        $admin->assignRole($role);

        return $admin;
    }

    public function test_guest_can_view_catalogue_but_cart_requires_authentication(): void
    {
        $product = Product::factory()->create(['stock' => 2]);
        $this->get('/shop')->assertOk()->assertSee($product->name);
        $this->get('/cart')->assertRedirect('/login');
    }

    public function test_user_can_add_update_and_checkout_with_server_side_prices(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 12.50, 'stock' => 4]);

        $this->actingAs($user)->post('/cart/products/'.$product->id, ['quantity' => 2, 'price' => 0])->assertRedirect('/cart');
        $this->actingAs($user)->patch('/cart/items/'.CartItem::first()->id, ['quantity' => 3])->assertRedirect();
        $this->actingAs($user)->post('/checkout')->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame('12.50', $order->items->first()->unit_price);
        $this->assertEquals(37.50, (float) $order->total);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 1]);
        $this->assertDatabaseMissing('cart_items', ['cart_id' => $user->cart->id]);
        $this->get('/orders/'.$order->id)->assertOk()->assertSee('37,50');
    }

    public function test_checkout_rolls_back_when_stock_changed(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 1, 'price' => 20]);
        $cart = $user->cart()->create([]);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 2]);

        $this->actingAs($user)->post('/checkout')->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 1]);
        $this->assertDatabaseHas('cart_items', ['cart_id' => $cart->id, 'quantity' => 2]);
    }

    public function test_cart_items_are_owned_by_the_authenticated_user(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $item = $owner->cart()->create([])->items()->create(['product_id' => Product::factory()->create()->id, 'quantity' => 1]);

        $this->actingAs($other)->patch('/cart/items/'.$item->id, ['quantity' => 2])->assertNotFound();
    }

    public function test_admin_can_manage_valid_products_and_cannot_delete_ordered_products(): void
    {
        $admin = $this->admin();
        $media = Media::factory()->create(['type' => 'album']);
        $this->actingAs($admin)->post('/admin/products', ['media_id' => $media->id, 'name' => 'Vinyle test', 'format' => 'vinyl', 'price' => 25, 'stock' => 3])->assertRedirect();
        $product = Product::where('name', 'Vinyle test')->firstOrFail();
        $this->assertDatabaseHas('products', ['id' => $product->id, 'format' => 'vinyl']);
        $this->actingAs(User::factory()->create())->get('/admin/products')->assertForbidden();
        $buyer = User::factory()->create();
        $order = $buyer->orders()->create(['total' => 25, 'status' => 'confirmed']);
        $order->items()->create(['product_id' => $product->id, 'quantity' => 1, 'unit_price' => 25]);
        $this->actingAs($admin)->delete('/admin/products/'.$product->id)->assertSessionHasErrors('product');
        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_admin_product_forms_render_real_fields_and_keep_media_selection(): void
    {
        $admin = $this->admin();
        $media = Media::factory()->create(['title' => 'Abbey Road', 'type' => 'album']);
        $product = Product::factory()->create(['media_id' => $media->id, 'name' => 'Vinyle Abbey Road']);

        $this->actingAs($admin)
            ->get('/admin/products/create')
            ->assertOk()
            ->assertSee('name="media_id"', false)
            ->assertSee('name="name"', false)
            ->assertSee('name="format"', false)
            ->assertSee('name="price"', false)
            ->assertSee('name="stock"', false)
            ->assertSee('Abbey Road')
            ->assertDontSee("@include('admin.products.form", false);

        $this->actingAs($admin)
            ->get('/admin/products/'.$product->id.'/edit')
            ->assertOk()
            ->assertSee('value="Vinyle Abbey Road"', false)
            ->assertSee('selected', false)
            ->assertDontSee("@include('admin.products.form", false);
    }

    public function test_product_validation_uses_french_field_names(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->from('/admin/products/create')
            ->post('/admin/products', ['media_id' => 999999, 'name' => '', 'format' => '', 'price' => '', 'stock' => ''])
            ->assertSessionHasErrors(['media_id', 'name', 'format', 'price', 'stock']);

        $errors = session('errors')->getBag('default')->getMessages();
        $this->assertStringContainsString('média', $errors['media_id'][0]);
        $this->assertStringNotContainsString('media_id', $errors['media_id'][0]);
    }

    public function test_admin_can_search_and_create_a_product_from_new_external_media(): void
    {
        Http::fake([
            'api.themoviedb.org/3/search/movie*' => Http::response(['results' => [[
                'id' => 777, 'title' => 'Film externe', 'overview' => 'Résumé', 'poster_path' => '/poster.jpg',
                'release_date' => '2026-01-02', 'vote_average' => 8, 'vote_count' => 10,
            ]]], 200),
            'api.themoviedb.org/3/movie/777*' => Http::response([
                'id' => 777, 'title' => 'Film externe', 'overview' => 'Résumé détaillé', 'poster_path' => '/poster.jpg',
                'release_date' => '2026-01-02', 'vote_average' => 8, 'vote_count' => 10,
            ], 200),
        ]);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get('/admin/products/create?media_search=Film%20externe&media_type=movie')
            ->assertOk()
            ->assertSee('Film externe')
            ->assertSee('Film')
            ->assertSee('name="external_selection"', false)
            ->assertSee('poster.jpg');

        $this->actingAs($admin)->post('/admin/products', [
            'external_selection' => 'tmdb|movie|777',
            'name' => 'Blu-ray Film externe',
            'format' => 'bluray',
            'price' => 24.90,
            'stock' => 4,
        ])->assertRedirect();

        $media = Media::where(['api_source' => 'tmdb', 'type' => 'movie', 'external_id' => '777'])->firstOrFail();
        $this->assertSame('Film externe', $media->title);
        $this->assertDatabaseHas('products', ['media_id' => $media->id, 'name' => 'Blu-ray Film externe']);
        $this->assertSame(1, Media::where(['api_source' => 'tmdb', 'type' => 'movie', 'external_id' => '777'])->count());
    }

    public function test_review_can_persist_media_without_a_release_date(): void
    {
        Http::fake(['api.themoviedb.org/3/movie/888*' => Http::response([
            'id' => 888, 'title' => 'Film sans date', 'overview' => 'Résumé',
        ], 200)]);
        $user = User::factory()->create();

        $this->actingAs($user)->post('/media/movie/888/reviews', ['rating' => 4])->assertRedirect();
        $this->assertDatabaseHas('media', ['external_id' => '888', 'release_date' => null]);
    }
}
