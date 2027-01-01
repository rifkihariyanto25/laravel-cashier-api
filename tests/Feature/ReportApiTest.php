<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ReportApiTest extends TestCase
{
    use RefreshDatabase;

    private function sell(string $waktu, array $items): string
    {
        $kode = (string) Str::uuid();
        $this->postJson('/api/sales', [
            'kode' => $kode,
            'dibayar' => 1000000,
            'waktu' => $waktu,
            'items' => collect($items)->map(fn ($jumlah, $nama) => [
                'product_id' => Product::firstOrCreate(['nama' => $nama], ['harga' => 1000.5])->id,
                'nama' => $nama,
                'harga' => 1000.5,
                'jumlah' => $jumlah,
            ])->values()->all(),
        ])->assertCreated();

        return $kode;
    }

    public function test_a_period_follows_the_day_of_the_shop_and_skips_cancelled_sales(): void
    {
        // Hari 30 Desember di WIB adalah 29 Des 17.00 sampai 30 Des 17.00 UTC
        $this->sell('2026-12-29T23:59:59+07:00', ['Kopi' => 9]);
        $first = $this->sell('2026-12-30T00:00:00+07:00', ['Kopi' => 1, 'Teh' => 3]);
        $last = $this->sell('2026-12-30T23:59:59+07:00', ['Kopi' => 1]);
        $cancelled = $this->sell('2026-12-30T12:00:00+07:00', ['Roti' => 50]);
        $this->sell('2026-12-31T00:00:00+07:00', ['Teh' => 9]);
        $this->postJson("/api/sales/$cancelled/cancel");
        $period = '?'.http_build_query(['dari' => '2026-12-30T00:00:00+07:00', 'sampai' => '2026-12-31T00:00:00+07:00']);

        $this->getJson("/api/report$period")->assertOk()->assertJson(['data' => [
            'omzet' => 5002.5,
            'transaksi' => 2,
            'terlaris' => [['nama' => 'Teh', 'jumlah' => 3], ['nama' => 'Kopi', 'jumlah' => 2]],
        ]]);
        $this->assertSame(
            [$last, $cancelled, $first],
            $this->getJson("/api/sales$period")->json('data.*.kode'),
        );
        $this->getJson('/api/sales')->assertJsonCount(5, 'data');
    }

    public function test_an_empty_or_wrong_period(): void
    {
        $this->getJson('/api/report?dari=2026-01-01&sampai=2026-01-02')
            ->assertOk()->assertJson(['data' => ['omzet' => 0, 'transaksi' => 0, 'terlaris' => []]]);
        $this->getJson('/api/report?dari=2026-01-02&sampai=2026-01-01')->assertUnprocessable();
        $this->getJson('/api/report?dari=2026-01-02')->assertUnprocessable();
        $this->getJson('/api/report?dari=besok-lusa&sampai=2026-01-02')->assertUnprocessable();
        $this->getJson('/api/report?dari[]=1&sampai[]=2')->assertUnprocessable();
    }
}
