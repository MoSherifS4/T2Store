<?php

namespace App\View\Components;

use Illuminate\View\Component;
use InvalidArgumentException;

/**
 * Inline Lucide icon, rendered on the server: <x-icon name="shopping-bag" class="size-5" />
 * SVG sources live in resources/svg/icons (copied from lucide-static).
 */
class Icon extends Component
{
    /** @var array<string, string> */
    private static array $cache = [];

    public function __construct(
        public string $name,
        public float $strokeWidth = 1.5,
    ) {}

    public function inner(): string
    {
        return self::$cache[$this->name] ??= $this->load();
    }

    private function load(): string
    {
        $path = resource_path("svg/icons/{$this->name}.svg");

        if (! is_file($path)) {
            throw new InvalidArgumentException("Unknown icon [{$this->name}].");
        }

        $svg = (string) file_get_contents($path);

        if (! preg_match('#<svg[^>]*>(.*)</svg>#s', $svg, $m)) {
            throw new InvalidArgumentException("Invalid icon file [{$this->name}].");
        }

        return trim(preg_replace('/\s+/', ' ', $m[1]));
    }

    public function render(): string
    {
        return <<<'BLADE'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $strokeWidth }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false" {{ $attributes->merge(['class' => 'icon']) }}>{!! $inner() !!}</svg>
BLADE;
    }
}
