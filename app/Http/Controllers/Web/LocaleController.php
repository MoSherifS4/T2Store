<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    /** POST /locale/{locale} — switches the whole site and returns to the same page. */
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        abort_unless(array_key_exists($locale, config('t2.locales')), 404);

        $request->session()->put('locale', $locale);

        return redirect()->to($this->safeReturnUrl($request));
    }

    private function safeReturnUrl(Request $request): string
    {
        $target = (string) $request->input('return', url()->previous());

        // Only ever go back to a page on this site.
        return str_starts_with($target, url('/')) ? $target : url('/');
    }
}
