{{--
    Full-poster slider in a native <dialog>, used as the site-wide welcome popup
    (auto-open, once per browser session; see components/offer-popup.blade.php). It can
    also be opened at a given slide by any data-offer-open="{id}" data-offer-index="{n}"
    button. Behavior lives in initOfferSliders() in resources/js/app.js.
--}}
@props([
    'offers',
    'id',
    'autoOpen' => false,
    'showAllLink' => false,
    'label' => 'Special offers',
])

@if ($offers->isNotEmpty())
<dialog class="offer-slider" id="{{ $id }}" data-offer-slider @if($autoOpen) data-offer-auto-open @endif aria-label="{{ $label }}">
    <div class="offer-slider-frame">
        <button type="button" class="offer-slider-close" data-offer-close aria-label="Close">&times;</button>

        <div class="offer-slider-track" data-offer-track>
            @foreach ($offers as $offer)
                <figure class="offer-slider-slide" aria-label="{{ $loop->iteration }} of {{ $offers->count() }}">
                    <img src="{{ \App\Support\CmsImage::url($offer->image) }}" alt="{{ $offer->title }}" class="offer-slider-image" loading="lazy" draggable="false">
                </figure>
            @endforeach
        </div>

        @if ($offers->count() > 1)
            <button type="button" class="offer-slider-arrow offer-slider-arrow-prev" data-offer-arrow="prev" aria-label="Previous offer">‹</button>
            <button type="button" class="offer-slider-arrow offer-slider-arrow-next" data-offer-arrow="next" aria-label="Next offer">›</button>
        @endif
    </div>

    <div class="offer-slider-footer">
        @if ($offers->count() > 1)
            <div class="offer-slider-dots">
                @foreach ($offers as $offer)
                    <button type="button" class="offer-slider-dot @if($loop->first) is-active @endif" data-offer-dot="{{ $loop->index }}" aria-label="Go to offer {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                @endforeach
            </div>
        @endif

        @if ($showAllLink)
            <a href="{{ route('special-offers') }}" class="offer-slider-link">View All Offers</a>
        @endif
    </div>
</dialog>
@endif
