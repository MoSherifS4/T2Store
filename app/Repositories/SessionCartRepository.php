<?php

namespace App\Repositories;

use App\Support\Cart\CartLine;
use Illuminate\Contracts\Session\Session;

/**
 * Stores the visitor's demo-bag state in their session. Nothing is written to
 * the database: the preview creates no orders and keeps no personal data.
 */
class SessionCartRepository
{
    private const KEY = 't2.bag';

    public function __construct(private readonly Session $session) {}

    /** @return array<string, CartLine> keyed by line key, in insertion order */
    public function lines(): array
    {
        $lines = [];

        foreach ($this->state()['lines'] as $row) {
            $line = CartLine::fromArray($row);
            $lines[$line->key()] = $line;
        }

        return $lines;
    }

    /** @param array<string, CartLine> $lines */
    public function saveLines(array $lines): void
    {
        $this->put('lines', array_values(array_map(fn (CartLine $l) => $l->toArray(), $lines)));
    }

    public function governorate(): ?string
    {
        return $this->state()['governorate'];
    }

    public function saveGovernorate(?string $code): void
    {
        $this->put('governorate', $code ?: null);
    }

    public function discount(): bool
    {
        return (bool) $this->state()['discount'];
    }

    public function saveDiscount(bool $applied): void
    {
        $this->put('discount', $applied);
    }

    public function payment(): string
    {
        return $this->state()['payment'];
    }

    public function savePayment(string $method): void
    {
        $this->put('payment', $method);
    }

    /** @return array{lines: list<array>, governorate: ?string, discount: bool, payment: string} */
    private function state(): array
    {
        return array_merge([
            'lines' => [],
            'governorate' => null,
            'discount' => false,
            'payment' => config('t2.payment.default', 'full'),
        ], (array) $this->session->get(self::KEY, []));
    }

    private function put(string $field, mixed $value): void
    {
        $state = $this->state();
        $state[$field] = $value;
        $this->session->put(self::KEY, $state);
    }
}
