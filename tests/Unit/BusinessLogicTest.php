<?php

namespace Tests\Unit;

use App\Services\CartService;
use App\Services\DiscountService;
use App\Services\PaymentCalculationService;
use App\Services\ShippingService;
use App\Support\Cart\CartLine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Section 6 of the specification: these must pass exactly.
 */
class BusinessLogicTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    #[Test]
    public function shipping_fee_follows_the_governorate_rules(): void
    {
        $shipping = $this->app->make(ShippingService::class);

        $this->assertSame(100, $shipping->fee('cairo'));
        $this->assertSame(150, $shipping->fee('giza'));
        $this->assertSame(150, $shipping->fee('sohag'));
        $this->assertSame(0, $shipping->fee('not-cairo'));
        $this->assertSame(0, $shipping->fee(''));
        $this->assertSame(0, $shipping->fee(null));
    }

    #[Test]
    public function cart_totals_with_discount_and_cairo_shipping(): void
    {
        $cart = $this->app->make(CartService::class);
        $lines = [new CartLine('relaxed-jacket', 'M', 'sand', 2)];

        $this->assertSame(
            ['subtotal' => 1780, 'saving' => 178, 'shipping' => 100, 'total' => 1702],
            $cart->totals($lines, 'cairo', true)->toArray(),
        );
    }

    #[Test]
    public function cart_totals_with_giza_shipping(): void
    {
        $cart = $this->app->make(CartService::class);
        $lines = [new CartLine('relaxed-jacket', 'M', 'sand', 2)];

        $this->assertSame(1752, $cart->totals($lines, 'giza', true)->total);
    }

    #[Test]
    public function an_empty_cart_totals_zero_even_with_a_governorate(): void
    {
        $cart = $this->app->make(CartService::class);

        $this->assertSame(
            ['subtotal' => 0, 'saving' => 0, 'shipping' => 0, 'total' => 0],
            $cart->totals([], 'cairo', true)->toArray(),
        );
    }

    #[Test]
    public function no_governorate_means_no_shipping(): void
    {
        $cart = $this->app->make(CartService::class);
        $totals = $cart->totals([new CartLine('everyday-top', 'S', 'olive', 1)], null, false);

        $this->assertSame(['subtotal' => 420, 'saving' => 0, 'shipping' => 0, 'total' => 420], $totals->toArray());
    }

    /** @return array<string, array{int, array{int, int, int}}> */
    public static function paymentCases(): array
    {
        return [
            '1702' => [1702, [1702, 150, 1552]],
            '1000' => [1000, [1000, 150, 850]],
            '150' => [150, [150, 150, 0]],
            '100' => [100, [100, 100, 0]],
            '0' => [0, [0, 0, 0]],
            'negative' => [-50, [0, 0, 0]],
        ];
    }

    /** @param array{int, int, int} $expected */
    #[Test]
    #[DataProvider('paymentCases')]
    public function payment_breakdown(int $total, array $expected): void
    {
        $breakdown = $this->app->make(PaymentCalculationService::class)->breakdown($total);

        $this->assertSame(
            ['onlineTotal' => $expected[0], 'deposit' => $expected[1], 'balance' => $expected[2]],
            $breakdown->toArray(),
        );
    }

    #[Test]
    public function only_t2demo_is_a_valid_code_ignoring_case_and_spaces(): void
    {
        $discounts = $this->app->make(DiscountService::class);

        $this->assertTrue($discounts->isValid('T2DEMO'));
        $this->assertTrue($discounts->isValid('  t2demo '));
        $this->assertFalse($discounts->isValid('T2 DEMO'));
        $this->assertFalse($discounts->isValid(''));
        $this->assertFalse($discounts->isValid(null));
        $this->assertSame(178, $discounts->saving(1780, true));
        $this->assertSame(0, $discounts->saving(1780, false));
    }
}
