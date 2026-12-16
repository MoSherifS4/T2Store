<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BagTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function add(string $product = 'relaxed-jacket', string $size = 'M', string $color = 'sand')
    {
        return $this->postJson('/bag/items', ['product_id' => $product, 'size' => $size, 'color' => $color]);
    }

    #[Test]
    public function a_size_is_required(): void
    {
        $this->postJson('/bag/items', ['product_id' => 'relaxed-jacket', 'color' => 'sand'])
            ->assertStatus(422)->assertJsonValidationErrors('size');
    }

    #[Test]
    public function the_same_product_size_and_colour_merge_into_one_line(): void
    {
        $this->add()->assertCreated()->assertJsonPath('data.count', 1);
        $this->add()->assertJsonPath('data.count', 2)->assertJsonCount(1, 'data.lines')->assertJsonPath('data.lines.0.quantity', 2);
        $this->add(size: 'L')->assertJsonPath('data.count', 3)->assertJsonCount(2, 'data.lines');
        $this->add(color: 'olive')->assertJsonCount(3, 'data.lines');
    }

    #[Test]
    public function the_full_spec_scenario_through_the_session_bag(): void
    {
        $this->add();
        $this->add();
        $this->patchJson('/bag/preferences', ['governorate' => 'cairo'])->assertOk();
        $this->postJson('/bag/discount', ['code' => 't2demo'])->assertOk()->assertJsonPath('message', 'تم تطبيق الخصم التجريبي.');

        $this->getJson('/bag')
            ->assertJsonPath('data.totals', ['subtotal' => 1780, 'saving' => 178, 'shipping' => 100, 'total' => 1702])
            ->assertJsonPath('data.payment', ['onlineTotal' => 1702, 'deposit' => 150, 'balance' => 1552]);

        $this->patchJson('/bag/preferences', ['governorate' => 'giza'])->assertJsonPath('data.totals.total', 1752);
        $this->patchJson('/bag/preferences', ['governorate' => null])->assertJsonPath('data.totals.shipping', 0);
    }

    #[Test]
    public function quantity_has_a_minimum_of_one_and_lines_can_be_removed(): void
    {
        $key = $this->add()->json('data.lines.0.key');

        $this->patchJson("/bag/items/$key", ['quantity' => 0])->assertStatus(422);
        $this->patchJson("/bag/items/$key", ['quantity' => 3])->assertOk()->assertJsonPath('data.count', 3)->assertJsonPath('data.lines.0.line_total', 2670);
        $this->deleteJson("/bag/items/$key")->assertOk()->assertJsonPath('data.count', 0)->assertJsonPath('data.totals.total', 0);
        $this->deleteJson("/bag/items/$key")->assertNotFound();
    }

    #[Test]
    public function invalid_codes_are_rejected_and_the_discount_can_be_removed(): void
    {
        $this->add();
        $this->postJson('/bag/discount', ['code' => 'NOPE'])->assertStatus(422)->assertJsonPath('message', 'الكود التجريبي غير صحيح. استخدمي T2DEMO.');
        $this->postJson('/bag/discount', ['code' => 'T2DEMO'])->assertJsonPath('data.discount', true)->assertJsonPath('data.totals.saving', 89);
        $this->deleteJson('/bag/discount')->assertJsonPath('data.discount', false)->assertJsonPath('data.totals.saving', 0);
    }

    #[Test]
    public function the_payment_preview_choice_is_kept(): void
    {
        $this->patchJson('/bag/preferences', ['payment' => 'deposit'])->assertJsonPath('data.payment_method', 'deposit');
        $this->patchJson('/bag/preferences', ['payment' => 'card'])->assertStatus(422);
    }

    #[Test]
    public function the_bag_page_and_header_badge_reflect_the_session(): void
    {
        $this->get('/cart')->assertOk()->assertSee('السلة لسه فاضية');

        $this->add();
        $this->add(product: 'everyday-top', size: 'S', color: 'olive');

        $this->get('/cart')->assertOk()
            ->assertSee('data-bag-count="2"', false)
            ->assertSee('جاكيت بقصّة مريحة')
            ->assertSee('M / رملي · تجريبي');
    }
}
