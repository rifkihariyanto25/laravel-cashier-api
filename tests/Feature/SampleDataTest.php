<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SampleDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_sample_data_is_added_once_and_never_to_a_shop_in_use(): void
    {
        $this->seed();
        $sales = Sale::count();
        $this->assertGreaterThan(30, $sales);
        $this->assertSame(0, Sale::whereColumn('dibayar', '<', 'total')->orWhere('waktu', '>', now())->count());

        $this->seed();
        $this->assertSame([12, $sales], [Product::count(), Sale::count()]);
    }
}
