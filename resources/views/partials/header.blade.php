@php
    $navLinks = [
        ['route' => 'home', 'label' => __('t2.layout.nav.collection')],
        ['route' => 'page.about', 'label' => __('t2.layout.nav.about')],
        ['route' => 'page.contact', 'label' => __('t2.layout.nav.contact')],
    ];
@endphp
<div class="bg-primary text-primary-foreground/90 text-center" style="font-size: 12px; letter-spacing: .04em;">
    <p class="shell py-2">{{ __('t2.layout.topbar') }}</p>
</div>

<header x-data="{ open: false }" @keydown.escape.window="open = false" class="relative z-40 bg-background border-b border-border">
    <div class="shell grid grid-cols-[1fr_auto_1fr] items-center h-[79px] tab:h-[104px]">
        {{-- Start: navigation --}}
        <div class="flex items-center">
            <nav aria-label="{{ __('t2.layout.nav_label') }}" class="hidden tab:flex items-center gap-7">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       @class(['relative py-1 text-[13px] font-medium transition-colors hover:text-gold-dark',
                               'text-foreground after:absolute after:inset-x-0 after:-bottom-0.5 after:h-px after:bg-gold-dark' => request()->routeIs($link['route']),
                               'text-foreground/80' => ! request()->routeIs($link['route'])])
                       @if (request()->routeIs($link['route'])) aria-current="page" @endif>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <button type="button" class="icon-btn tab:hidden -ms-2"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-drawer"
                    :aria-label="open ? @js(__('t2.layout.menu_close')) : @js(__('t2.layout.menu_open'))"
                    aria-label="{{ __('t2.layout.menu_open') }}">
                <x-icon name="menu" class="size-5" x-show="!open" />
                <x-icon name="x" class="size-5" x-show="open" x-cloak />
            </button>
        </div>

        {{-- Center: logo --}}
        <a href="{{ route('home') }}" class="block" aria-label="{{ __('t2.layout.home_aria') }}">
            <img src="{{ asset('images/t2-logo.png') }}" alt="{{ __('t2.layout.logo_alt') }}"
                 width="62" height="66" class="w-[49px] h-[53px] tab:w-[62px] tab:h-[66px] object-contain">
        </a>

        {{-- End: language + bag --}}
        <div class="flex items-center justify-end gap-1 tab:gap-2">
            <form method="POST" action="{{ route('locale.switch', $otherLocale) }}">
                @csrf
                <input type="hidden" name="return" value="{{ url()->full() }}">
                <button type="submit" class="btn-ghost h-10 rounded-md px-3 text-[13px] font-medium tracking-wide hover:bg-muted transition-colors"
                        lang="{{ $otherLocale }}" aria-label="{{ __('t2.layout.lang_toggle_aria') }}">
                    {{ __('t2.layout.lang_toggle') }}
                </button>
            </form>

            <a href="{{ route('cart.show') }}" class="icon-btn relative"
               x-data
               :aria-label="@js(__('t2.layout.bag_aria', ['count' => '__N__'])).replace('__N__', $store.bag.count)"
               aria-label="{{ __('t2.layout.bag_aria', ['count' => $bagCount]) }}">
                <x-icon name="shopping-bag" class="size-5" />
                <span class="absolute top-0.5 end-0.5 min-w-[17px] h-[17px] px-1 rounded-full bg-gold text-foreground text-[10px] font-semibold leading-[17px] text-center"
                      x-show="$store.bag.count > 0"
                      x-text="$store.bag.count"
                      :class="{ 'badge-bump': $store.bag.bump }"
                      @if ($bagCount === 0) style="display:none" @endif
                      aria-hidden="true">{{ $bagCount }}</span>
            </a>
        </div>
    </div>

    {{-- Mobile drawer --}}
    <div x-show="open" x-cloak class="tab:hidden fixed inset-0 z-50" id="mobile-drawer">
        <div class="absolute inset-0 bg-foreground/30"
             x-show="open"
             x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             @click="open = false"></div>

        <nav aria-label="{{ __('t2.layout.nav_label') }}"
             class="absolute inset-y-0 start-0 w-[78%] max-w-[320px] bg-background shadow-soft flex flex-col"
             x-show="open"
             x-transition:enter="transition-transform duration-300 ease-out"
             x-transition:enter-start="ltr:-translate-x-full rtl:translate-x-full" x-transition:enter-end="translate-x-0"
             x-transition:leave="transition-transform duration-200 ease-in"
             x-transition:leave-start="translate-x-0" x-transition:leave-end="ltr:-translate-x-full rtl:translate-x-full"
             @click="open = false">
            <div class="flex items-center justify-between h-[79px] px-[5.5%] border-b border-border">
                <img src="{{ asset('images/t2-logo.png') }}" alt="" width="49" height="53" class="w-[44px] h-[48px] object-contain">
                <button type="button" class="icon-btn" aria-label="{{ __('t2.layout.menu_close') }}">
                    <x-icon name="x" class="size-5" />
                </button>
            </div>
            <ul class="flex flex-col px-[5.5%] py-4">
                @foreach ([...$navLinks, ['route' => 'page.shipping', 'label' => __('t2.layout.nav.shipping')]] as $link)
                    <li>
                        <a href="{{ route($link['route']) }}"
                           class="flex items-center py-3.5 text-[15px] border-b border-border/70 hover:text-gold-dark transition-colors"
                           @if (request()->routeIs($link['route'])) aria-current="page" @endif>
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</header>

<div class="border-b border-border">
    <p class="shell flex flex-wrap items-center justify-center gap-x-2 gap-y-1 py-2 text-muted-foreground text-center" style="font-size: 11.5px;">
        <x-icon name="info" class="size-3.5" />
        <span>{{ __('t2.layout.review_notice') }}</span>
        <span aria-hidden="true">·</span>
        <a href="{{ route('page.setup') }}" class="underline underline-offset-2 decoration-border hover:text-gold-dark hover:decoration-gold-dark transition-colors">{{ __('t2.layout.setup_notes') }}</a>
    </p>
</div>
