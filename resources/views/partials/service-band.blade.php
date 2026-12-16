<section class="border-t border-border bg-secondary/60 mt-20" aria-label="T2">
    <div class="shell grid grid-cols-1 tab:grid-cols-3 gap-6 tab:gap-8 py-9">
        <div class="flex items-start gap-3.5">
            <x-icon name="truck" class="size-5 text-gold-dark mt-0.5" />
            <div>
                <p class="font-semibold text-[13.5px]">{{ __('t2.layout.service.delivery_title') }}</p>
                <p class="muted text-[12.5px]">{{ __('t2.layout.service.delivery_text') }}</p>
            </div>
        </div>
        <div class="flex items-start gap-3.5">
            <x-icon name="package-check" class="size-5 text-gold-dark mt-0.5" />
            <div>
                <p class="font-semibold text-[13.5px]">{{ __('t2.layout.service.details_title') }}</p>
                <p class="muted text-[12.5px]">{{ __('t2.layout.service.details_text') }}</p>
            </div>
        </div>
        <div class="flex items-start gap-3.5">
            <x-icon name="instagram" class="size-5 text-gold-dark mt-0.5" />
            <div>
                <p class="font-semibold text-[13.5px]">{{ __('t2.layout.service.help_title') }}</p>
                <a href="{{ $instagram['url'] }}" target="_blank" rel="noopener noreferrer" class="btn-link text-[12.5px]">{{ __('t2.layout.service.help_link') }}</a>
            </div>
        </div>
    </div>
</section>
