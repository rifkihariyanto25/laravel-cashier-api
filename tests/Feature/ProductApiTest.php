<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_can_be_read(): void
    {
        $product = Product::create(['nama' => 'Kopi', 'harga' => 75000]);

        $this->getJson('/api/product')->assertOk()->assertJsonPath('data.0.nama', 'Kopi');
        $this->getJson("/api/product/{$product->id}")->assertOk()->assertJsonPath('data.nama', 'Kopi');
    }

    public function test_products_cannot_be_changed_through_the_api(): void
    {
        $product = Product::create(['nama' => 'Kopi', 'harga' => 75000]);

        $this->postJson('/api/product', ['nama' => 'Teh', 'harga' => 5000])->assertMethodNotAllowed();
        $this->putJson("/api/product/{$product->id}", ['nama' => 'Teh', 'harga' => 1])->assertMethodNotAllowed();
        $this->deleteJson("/api/product/{$product->id}")->assertMethodNotAllowed();

        $this->assertSame(['Kopi'], Product::pluck('nama')->all());
    }
}
