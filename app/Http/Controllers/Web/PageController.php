<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/**
 * About, contact, shipping, returns, privacy and setup share one layout.
 */
class PageController extends Controller
{
    public const PAGES = ['about', 'contact', 'shipping', 'returns', 'privacy', 'setup'];

    public function __invoke(string $page): View
    {
        abort_unless(in_array($page, self::PAGES, true), 404);

        return view("pages.$page", ['page' => $page]);
    }
}
