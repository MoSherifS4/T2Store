<footer class="bg-background border-t border-border">
    <div class="shell grid grid-cols-1 tab:grid-cols-2 desk:grid-cols-[1.4fr_1fr_1fr] gap-10 pt-14 pb-10">
        <div>
            <a href="{{ route('home') }}" class="inline-block" aria-label="{{ __('t2.layout.home_aria') }}">
                <img src="{{ asset('images/t2-logo.png') }}" alt="{{ __('t2.layout.logo_alt') }}" width="56" height="60" class="w-[56px] h-[60px] object-contain" loading="lazy">
            </a>
            <p class="mt-4 text-[15px] font-medium">{{ __('t2.layout.footer.tagline') }}</p>
            <p class="muted text-[12.5px] mt-1">{{ __('t2.layout.footer.sub') }}</p>
        </div>

        <nav aria-label="{{ __('t2.layout.footer.links_label') }}">
            <ul class="grid gap-2.5 text-[13px]">
                @foreach (['about' => 'page.about', 'shipping' => 'page.shipping', 'returns' => 'page.returns', 'privacy' => 'page.privacy', 'contact' => 'page.contact'] as $key => $route)
                    <li><a href="{{ route($route) }}" class="text-foreground/80 hover:text-gold-dark transition-colors">{{ __("t2.layout.footer.$key") }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div>
            <a href="{{ $instagram['url'] }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 text-[13px] font-medium hover:text-gold-dark transition-colors">
                <x-icon name="instagram" class="size-4" />
                <span dir="ltr">{{ $instagram['handle'] }}</span>
                <x-icon name="arrow-up-right" class="size-3.5 rtl:-scale-x-100" />
            </a>
        </div>
    </div>

    <div class="border-t border-border">
        <div class="shell flex flex-col tab:flex-row items-center justify-between gap-2 py-5 muted text-[11.5px]">
            <p dir="ltr">© 2026 T2</p>
            <p>{{ __('t2.layout.footer.draft') }}</p>
        </div>
    </div>
</footer>
