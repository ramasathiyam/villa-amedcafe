<?php

namespace Database\Seeders;

use App\Models\SpecialOffer;
use Illuminate\Database\Seeder;

/**
 * The four "Direct Booking" poster variants. The posters say "valid until 31 May 2026",
 * but display_until is left NULL on purpose: the admin decides the real display window
 * via Admin > Special Offers.
 */
class SpecialOfferSeeder extends Seeder
{
    public function run(): void
    {
        $description = 'Up to 20% off for Indonesian citizens & KITAS holders, plus extra benefits when you stay 2 nights or more.';

        $offers = [
            ['title' => 'Direct Booking: Ocean Escape', 'image' => '/images/offers/direct-booking-ocean.jpg'],
            ['title' => 'Direct Booking: Wellness Retreat', 'image' => '/images/offers/direct-booking-wellness.jpg'],
            ['title' => 'Direct Booking: Reef Discovery', 'image' => '/images/offers/direct-booking-reef.jpg'],
            ['title' => 'Direct Booking: Snorkel Adventure', 'image' => '/images/offers/direct-booking-snorkel.jpg'],
        ];

        foreach ($offers as $index => $offer) {
            SpecialOffer::updateOrCreate(
                ['title' => $offer['title']],
                [
                    'label' => 'Direct Booking',
                    'description' => $description,
                    'image' => $offer['image'],
                    'display_from' => null,
                    'display_until' => null,
                    'show_in_popup' => true,
                    'is_active' => true,
                    'sort_order' => $index,
                ]
            );
        }
    }
}
