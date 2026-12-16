<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Color;
use App\Models\Governorate;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class CatalogSeedTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    #[Test]
    public function there_are_exactly_twelve_products_in_the_spec_order(): void
    {
        $this->assertSame(12, Product::count());
        $this->assertSame([
            'relaxed-jacket', 'wide-leg-pants', 'everyday-cardigan', 'flowing-skirt',
            'soft-pullover', 'essential-dress', 'classic-blouse', 'everyday-top',
            'light-jacket', 'straight-pants', 'long-cardigan', 'pleated-skirt',
        ], Product::ordered()->pluck('slug')->all());
    }

    #[Test]
    public function every_third_product_from_index_two_is_preorder(): void
    {
        $preorder = Product::ordered()->get()
            ->filter(fn (Product $p) => $p->availability === Product::PREORDER)
            ->pluck('slug')->values()->all();

        $this->assertSame(['everyday-cardigan', 'essential-dress', 'light-jacket', 'pleated-skirt'], $preorder);
    }

    #[Test]
    public function products_keep_their_category_colour_price_and_sizes(): void
    {
        $jacket = Product::with(['category', 'color'])->where('slug', 'relaxed-jacket')->firstOrFail();

        $this->assertSame('jackets', $jacket->category->code);
        $this->assertSame('sand', $jacket->color->code);
        $this->assertSame(890, $jacket->price);
        $this->assertSame(['S', 'M', 'L', 'XL'], $jacket->sizes);
        $this->assertSame('جاكيت بقصّة مريحة', $jacket->name_ar);
    }

    #[Test]
    public function reference_data_matches_the_spec(): void
    {
        $this->assertSame(9, Category::count());
        $this->assertSame(['ivory', 'olive', 'charcoal', 'sand'], Color::ordered()->pluck('code')->all());
        $this->assertSame(27, Governorate::count());
        $this->assertSame(['cairo', 'giza', 'alexandria'], Governorate::ordered()->limit(3)->pluck('code')->all());
        $this->assertSame('sohag', Governorate::ordered()->get()->last()->code);
    }

    #[Test]
    public function seeding_twice_does_not_duplicate_anything(): void
    {
        $this->seed();

        $this->assertSame(12, Product::count());
        $this->assertSame(27, Governorate::count());
    }
}
