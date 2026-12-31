@extends('layouts.app')

@section('title', 'Special Offers — Amed Café & Hotel Kebun Wayan')
@section('description', 'Exclusive direct-booking offers at Amed Café & Hotel Kebun Wayan, Bali.')

@section('content')
    <x-sections.hero
        title="Special Offers"
        subtitle="Exclusive benefits when you book directly with us."
        :image="['src' => '/images/home/promo-amed-escape.png', 'alt' => 'Amed coastline near Amed Café & Hotel Kebun Wayan']"
    />

    <section class="offer-list-section">
        @if ($offers->isEmpty())
            <p class="offer-list-empty">There are no special offers right now. Please check back soon.</p>
        @else
            <div class="offer-list" data-reveal-group>
                @foreach ($offers as $offer)
                    <button
                        type="button"
                        class="offer-card"
                        data-reveal-item
                        style="--stagger-i: {{ min($loop->index, 6) }}"
                        data-offer-view="{{ \App\Support\CmsImage::url($offer->image) }}"
                        data-offer-view-alt="{{ $offer->title }}"
                        aria-label="View full poster: {{ $offer->title }}"
                    >
                        <img src="{{ \App\Support\CmsImage::url($offer->image) }}" alt="" class="offer-card-image" loading="lazy">
                        <span class="offer-card-overlay" aria-hidden="true"></span>
                        <span class="offer-card-content">
                            @if ($offer->label)
                                <span class="offer-card-label">{{ $offer->label }}</span>
                            @endif
                            <span class="offer-card-title">{{ $offer->title }}</span>
                            @if ($offer->description)
                                <span class="offer-card-description">{{ $offer->description }}</span>
                            @endif
                            <span class="offer-card-cta">View Offer</span>
                        </span>
                    </button>
                @endforeach
            </div>
        @endif
    </section>

    @if ($offers->isNotEmpty())
        {{-- Full-screen view of the clicked card's poster; see initOfferViewer() in app.js. --}}
        <dialog class="offer-viewer" data-offer-viewer aria-label="Offer poster">
            <button type="button" class="offer-viewer-close" data-offer-viewer-close aria-label="Close">&times;</button>
            <img src="" alt="" class="offer-viewer-image" data-offer-viewer-image>
        </dialog>
    @endif
@endsection
