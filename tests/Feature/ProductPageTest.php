<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_can_be_added_viewed_changed_and_deleted(): void
    {
        $this->post('/products', ['nama' => 'Kopi <b>', 'harga' => 75000])->assertRedirect('/products');
        $product = Product::sole();

        $this->get('/products')->assertOk()->assertSee("/products/{$product->id}");
        $this->get("/products/{$product->id}")
            ->assertOk()
            ->assertSee('Kopi <b>')
            ->assertSee('Rp75.000')
            ->assertSee('Tidak ada deskripsi.');

        $this->put("/products/{$product->id}", ['nama' => 'Teh', 'harga' => 5000])->assertRedirect('/products');
        $this->assertSame('Teh', $product->fresh()->nama);

        $this->delete("/products/{$product->id}")->assertRedirect('/products');
        $this->assertSame(0, Product::count());
    }

    public function test_saving_an_old_form_does_not_undo_stock_sold_meanwhile(): void
    {
        $product = Product::create(['nama' => 'Kopi', 'harga' => 75000, 'stok' => 7]);
        $form = ['nama' => 'Kopi', 'harga' => 80000, 'stok_awal' => '10'];

        $this->put("/products/{$product->id}", [...$form, 'stok' => '10']);
        $this->assertSame(7, $product->fresh()->stok);

        $this->put("/products/{$product->id}", [...$form, 'stok' => '24']);
        $this->assertSame(24, $product->fresh()->stok);

        $this->put("/products/{$product->id}", [...$form, 'stok' => '']);
        $this->assertNull($product->fresh()->stok);
    }
}
