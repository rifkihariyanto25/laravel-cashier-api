<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_everything_is_open_without_a_password(): void
    {
        $this->get('/products')->assertOk();
        $this->getJson('/api/product')->assertOk();
    }

    public function test_a_password_protects_the_pages_and_the_api(): void
    {
        config(['app.shop_password' => 'rahasia: é']);
        $product = Product::create(['nama' => 'Kopi', 'harga' => 2000]);

        $this->get('/products')->assertUnauthorized()->assertHeader('WWW-Authenticate');
        $this->delete("/products/{$product->id}")->assertUnauthorized();
        $this->getJson('/api/report')->assertUnauthorized()->assertJson(['message' => 'Kata sandi toko salah.']);
        $this->postJson('/api/sales', [])->assertUnauthorized();
        $this->assertSame(1, Product::count());
        $this->get('/up')->assertOk();

        $this->withBasicAuth('laci', 'rahasia: é')->getJson('/api/product')->assertOk();
        $this->withBasicAuth('siapa saja', 'rahasia: é')->get('/products')->assertOk();
    }

    public function test_guessing_is_slowed_down(): void
    {
        config(['app.shop_password' => 'rahasia']);

        foreach (range(1, 10) as $i) {
            $this->withBasicAuth('laci', "tebakan$i")->getJson('/api/product')->assertUnauthorized();
        }
        $this->withBasicAuth('laci', 'tebakan')->getJson('/api/product')->assertStatus(429);
        $this->travel(61)->seconds();
        $this->withBasicAuth('laci', 'rahasia')->getJson('/api/product')->assertOk();
    }
}
