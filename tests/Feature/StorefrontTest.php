<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    #[Test]
    public function every_route_renders_in_arabic_by_default(): void
    {
        foreach (['/', '/product/relaxed-jacket', '/cart', '/about', '/contact', '/shipping', '/returns', '/privacy', '/setup'] as $url) {
            $this->get($url)->assertOk()->assertSee('<html lang="ar" dir="rtl">', false);
        }

        $this->get('/')->assertSee('The everyday edit | قطع لكل يوم — T2', false)->assertSee('قطع لكل يوم');
        $this->get('/product/relaxed-jacket')->assertSee('<title>Relaxed jacket | Demo — T2</title>', false);
        $this->get('/setup')->assertSee('Preview setup notes | ملاحظات الإعداد — T2', false);
    }

    #[Test]
    public function the_language_switch_flips_the_whole_site(): void
    {
        $this->post('/locale/en', ['return' => url('/about')])->assertRedirect(url('/about'));

        $this->get('/about')->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('About T2 — T2', false)
            ->assertSee("T2 is an Egyptian women&#039;s casual clothing brand.", false)
            ->assertSee('عربي');

        $this->post('/locale/ar')->assertRedirect();
        $this->get('/')->assertSee('dir="rtl"', false)->assertSee('EN');
    }

    #[Test]
    public function the_locale_switch_never_redirects_off_site(): void
    {
        $this->post('/locale/en', ['return' => 'https://evil.example'])->assertRedirect(url('/'));
    }

    #[Test]
    public function unknown_pages_and_pieces_are_404(): void
    {
        $this->get('/nowhere')->assertNotFound()->assertSee('404');
        $this->get('/product/unknown')->assertNotFound()
            ->assertSee('Unavailable piece | Demo — T2', false)
            ->assertSee('القطعة غير موجودة');
    }

    #[Test]
    public function collection_renders_all_twelve_pieces_with_arabic_prices(): void
    {
        $response = $this->get('/');

        $response->assertSee('٨٩٠')->assertSee('جاكيت بقصّة مريحة')->assertSee('١٢ قطعة تجريبية');
        $this->assertSame(12, substr_count($response->getContent(), 'class="product-card'));
    }
}
