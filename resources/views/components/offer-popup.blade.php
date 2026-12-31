{{--
    Welcome popup with every visible offer that has "Show in welcome popup" ticked
    (Admin > Special Offers). One query per page load; renders nothing when there are
    none. Opens once per browser session (sessionStorage), see initOfferSliders().
--}}
@php
    $popupOffers = \App\Models\SpecialOffer::inPopup()->get();
@endphp
<x-sections.offer-slider
    :offers="$popupOffers"
    id="offer-popup"
    :auto-open="true"
    :show-all-link="true"
    label="Special offers for you"
/>
