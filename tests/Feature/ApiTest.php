<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    #[Test]
    public function it_lists_products_with_pagination(): void
    {
        $this->getJson('/api/products?per_page=5')
            ->assertOk()
            ->assertJsonCount(5, 'data')
            ->assertJsonPath('meta.total', 12)
            ->assertJsonPath('meta.last_page', 3)
            ->assertJsonPath('data.0.id', 'relaxed-jacket')
            ->assertJsonStructure(['data' => [['id', 'name', 'name_ar', 'name_en', 'category', 'color', 'price', 'price_formatted', 'availability', 'sizes', 'url']], 'links', 'meta']);
    }

    #[Test]
    public function filters_combine_with_and(): void
    {
        $ids = fn (string $query) => collect($this->getJson("/api/products?per_page=48&$query")->assertOk()->json('data'))->pluck('id')->all();

        $this->assertSame(['relaxed-jacket', 'light-jacket'], $ids('category=jackets'));
        $this->assertSame(['light-jacket'], $ids('category=jackets&availability=preorder'));
        $this->assertSame(['everyday-cardigan', 'pleated-skirt', 'everyday-top'], $ids('color=olive&sort=price-desc'));
        $this->assertSame(['everyday-top', 'flowing-skirt', 'straight-pants'], array_slice($ids('price=under-700&sort=price-asc'), 0, 3));
        $this->assertCount(5, $ids('price=700-plus'));
        $this->assertSame(['soft-pullover'], $ids('q=KNIT'));
        $this->assertSame(['everyday-cardigan', 'everyday-top'], $ids('q='.urlencode('يومي')));
        $this->assertSame([], $ids('q=zzz'));
        $this->assertCount(12, $ids('size=M'));
    }

    #[Test]
    public function price_sort_keeps_catalog_order_for_ties(): void
    {
        $prices = collect($this->getJson('/api/products?per_page=48&sort=price-asc')->json('data'))->pluck('price')->all();
        $sorted = $prices;
        sort($sorted);

        $this->assertSame($sorted, $prices);
    }

    #[Test]
    public function invalid_filters_are_rejected_with_422(): void
    {
        $this->getJson('/api/products?category=hats')->assertStatus(422)->assertJsonValidationErrors('category');
        $this->getJson('/api/products?sort=random')->assertStatus(422);
        $this->getJson('/api/products?per_page=500')->assertStatus(422);
    }

    #[Test]
    public function it_shows_one_product_or_a_json_404(): void
    {
        $response = $this->getJson('/api/products/essential-dress?lang=en')
            ->assertOk()
            ->assertJsonPath('data.name', 'Essential dress')
            ->assertJsonPath('data.availability', 'preorder');

        // ICU versions differ on the space after "EGP" (regular vs non-breaking).
        $this->assertSame('EGP 950', str_replace("\u{00A0}", ' ', $response->json('data.price_formatted')));

        $this->getJson('/api/products/nope')->assertNotFound()->assertJsonStructure(['message']);
    }

    #[Test]
    public function reference_endpoints_return_the_seeded_data(): void
    {
        $this->getJson('/api/categories')->assertOk()->assertJsonCount(9, 'data')->assertJsonPath('data.0.id', 'all');
        $this->getJson('/api/colors')->assertOk()->assertJsonCount(4, 'data');
        $this->getJson('/api/governorates')->assertOk()->assertJsonCount(27, 'data')
            ->assertJsonPath('data.0.shipping_fee', 100)
            ->assertJsonPath('data.1.shipping_fee', 150);
    }

    #[Test]
    public function it_calculates_a_cart_statelessly(): void
    {
        $this->postJson('/api/cart/calculate', [
            'lines' => [['product_id' => 'relaxed-jacket', 'size' => 'M', 'color' => 'sand', 'quantity' => 2]],
            'governorate' => 'cairo',
            'discount_code' => 't2demo',
        ])->assertOk()
            ->assertJsonPath('data.discount_applied', true)
            ->assertJsonPath('data.totals', ['subtotal' => 1780, 'saving' => 178, 'shipping' => 100, 'total' => 1702])
            ->assertJsonPath('data.payment', ['onlineTotal' => 1702, 'deposit' => 150, 'balance' => 1552]);

        $this->postJson('/api/cart/calculate', ['lines' => [], 'governorate' => 'giza'])
            ->assertOk()->assertJsonPath('data.totals.total', 0);

        $this->postJson('/api/cart/calculate', ['lines' => [['product_id' => 'nope', 'quantity' => 1]]])
            ->assertStatus(422)->assertJsonValidationErrors('lines.0.product_id');
    }

    #[Test]
    public function it_validates_discount_codes(): void
    {
        $this->postJson('/api/cart/validate-discount', ['code' => ' T2DEMO '])->assertOk()->assertJsonPath('data.valid', true)->assertJsonPath('data.percent', 10);
        $this->postJson('/api/cart/validate-discount', ['code' => 'SALE'])->assertOk()->assertJsonPath('data.valid', false);
    }
}
