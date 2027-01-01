<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SaleApiTest extends TestCase
{
    use RefreshDatabase;

    private Product $kopi;

    private Product $jasa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->kopi = Product::create(['nama' => 'Kopi', 'harga' => 12500.5, 'stok' => 3]);
        $this->jasa = Product::create(['nama' => 'Isi galon', 'harga' => 6000]);
    }

    private function sale(array $changes = []): array
    {
        return [
            'kode' => (string) Str::uuid(),
            'dibayar' => 50000,
            'items' => [
                ['product_id' => $this->kopi->id, 'harga' => 12500.5, 'jumlah' => 2],
                ['product_id' => $this->jasa->id, 'harga' => 6000, 'jumlah' => 1],
            ],
            ...$changes,
        ];
    }

    public function test_a_sale_is_recorded_and_reduces_counted_stock(): void
    {
        $this->postJson('/api/sales', $this->sale())
            ->assertCreated()
            ->assertJsonPath('data.total', 31001)
            ->assertJsonCount(2, 'data.items');

        $this->assertSame(1, $this->kopi->fresh()->stok);
        $this->assertNull($this->jasa->fresh()->stok);

        $this->kopi->update(['nama' => 'Kopi baru', 'harga' => 99000]);
        $this->jasa->delete();
        $this->getJson('/api/sales')
            ->assertOk()
            ->assertJsonPath('data.0.items.0.nama', 'Kopi')
            ->assertJsonPath('data.0.items.1.nama', 'Isi galon');
    }

    public function test_sending_the_same_sale_twice_records_it_once(): void
    {
        $sale = $this->sale();

        $this->postJson('/api/sales', $sale)->assertCreated();
        $this->postJson('/api/sales', $sale)->assertOk()->assertJsonPath('data.kode', $sale['kode']);

        $this->assertSame(1, Sale::count());
        $this->assertSame(1, $this->kopi->fresh()->stok);
    }

    public function test_selling_more_than_the_counted_stock_is_allowed(): void
    {
        $items = [['product_id' => $this->kopi->id, 'harga' => 12500.5, 'jumlah' => 4]];

        $this->postJson('/api/sales', $this->sale(['items' => $items, 'dibayar' => 50002]))->assertCreated();

        $this->assertSame(-1, $this->kopi->fresh()->stok);
    }

    public function test_wrong_sales_are_refused_and_change_nothing(): void
    {
        $item = ['product_id' => $this->kopi->id, 'harga' => 12500.5, 'jumlah' => 1];

        $this->postJson('/api/sales', $this->sale(['dibayar' => 31000]))
            ->assertUnprocessable()->assertJsonPath('message', 'Uang yang diterima kurang.');
        $this->postJson('/api/sales', $this->sale(['items' => [[...$item, 'harga' => 1]]]))->assertConflict();
        $this->postJson('/api/sales', $this->sale(['items' => [[...$item, 'product_id' => 999]]]))->assertConflict();
        $this->postJson('/api/sales', $this->sale(['items' => [[...$item, 'jumlah' => -5]]]))->assertUnprocessable();
        $this->postJson('/api/sales', $this->sale(['items' => [$item, $item]]))->assertUnprocessable();
        $this->postJson('/api/sales', $this->sale(['items' => []]))->assertUnprocessable();
        $this->postJson('/api/sales', $this->sale(['kode' => 'abc']))->assertUnprocessable();

        $this->assertSame(0, Sale::count());
        $this->assertSame(3, $this->kopi->fresh()->stok);
    }

    public function test_cancelling_returns_the_stock_once(): void
    {
        $sale = $this->sale();
        $this->postJson('/api/sales', $sale);

        $this->postJson("/api/sales/{$sale['kode']}/cancel")->assertOk();
        $cancelled = $this->postJson("/api/sales/{$sale['kode']}/cancel")->assertOk();

        $this->assertNotNull($cancelled->json('data.dibatalkan_pada'));
        $this->assertSame(3, $this->kopi->fresh()->stok);
        $this->postJson('/api/sales/'.Str::uuid().'/cancel')->assertNotFound();
    }
}
