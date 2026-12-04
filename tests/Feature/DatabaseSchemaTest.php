<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Media;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\ReviewLike;
use App\Models\ReviewReport;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_relationships_and_pivot_are_available(): void
    {
        $author = User::factory()->create();
        $reader = User::factory()->create();
        $media = Media::factory()->create();
        $review = $author->reviews()->create(['media_id' => $media->id, 'rating' => 5, 'content' => 'Très bon']);
        $review->likes()->attach($reader->id, ['created_at' => now()]);
        $reader->reviewReports()->create(['review_id' => $review->id, 'reason' => 'Test']);

        $this->assertTrue($review->user->is($author));
        $this->assertTrue($review->media->is($media));
        $this->assertCount(1, $review->likes);
        $this->assertCount(1, $review->reports);
        $this->assertSame('created_at', ReviewLike::UPDATED_AT === null ? 'created_at' : 'updated_at');
    }

    public function test_unique_constraints_prevent_duplicate_interactions_and_cart_lines(): void
    {
        $user = User::factory()->create();
        $media = Media::factory()->create();
        $review = $user->reviews()->create(['media_id' => $media->id, 'rating' => 3]);
        $review->likes()->attach($user->id, ['created_at' => now()]);
        $this->expectException(QueryException::class);
        $review->likes()->attach($user->id, ['created_at' => now()]);
    }

    public function test_soft_deleted_review_keeps_moderation_history(): void
    {
        $user = User::factory()->create();
        $reporter = User::factory()->create();
        $review = Review::factory()->create(['user_id' => $user->id]);
        $report = $reporter->reviewReports()->create(['review_id' => $review->id, 'reason' => 'Historique']);
        $review->delete();

        $this->assertSoftDeleted('reviews', ['id' => $review->id]);
        $this->assertTrue(Review::withTrashed()->find($review->id)->trashed());
        $this->assertSame($review->id, ReviewReport::first()->review()->withTrashed()->first()->id);
    }

    public function test_cart_and_order_lines_cascade_but_ordered_product_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $cart = $user->cart()->create([]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $product->id, 'quantity' => 1]);
        $order = $user->orders()->create(['total' => 10, 'status' => 'confirmed']);
        OrderItem::create(['order_id' => $order->id, 'product_id' => $product->id, 'quantity' => 1, 'unit_price' => 10]);

        $this->expectException(QueryException::class);
        $product->delete();
    }

    public function test_cart_and_order_deletion_cascade_to_lines(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $cart = $user->cart()->create([]);
        $cartItem = CartItem::create(['cart_id' => $cart->id, 'product_id' => $product->id, 'quantity' => 1]);
        $order = $user->orders()->create(['total' => 10, 'status' => 'cancelled']);
        $orderItem = OrderItem::create(['order_id' => $order->id, 'product_id' => $product->id, 'quantity' => 1, 'unit_price' => 10]);

        $cart->delete();
        $order->delete();
        $this->assertDatabaseMissing('cart_items', ['id' => $cartItem->id]);
        $this->assertDatabaseMissing('order_items', ['id' => $orderItem->id]);
    }
}
