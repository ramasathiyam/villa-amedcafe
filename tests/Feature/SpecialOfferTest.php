<?php

namespace Tests\Feature;

use App\Models\SpecialOffer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SpecialOfferTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin', 'email' => 'admin-'.uniqid().'@example.com',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);
    }

    private function makeOffer(array $overrides = []): SpecialOffer
    {
        return SpecialOffer::create(array_merge([
            'label' => 'Direct Booking',
            'title' => 'Test Offer',
            'description' => 'Short description.',
            'image' => '/images/offers/direct-booking-ocean.jpg',
            'show_in_popup' => true,
            'is_active' => true,
            'sort_order' => 0,
        ], $overrides));
    }

    // ---- Public page ----

    public function test_page_lists_visible_offers_as_cards_with_full_screen_viewer(): void
    {
        $this->makeOffer(['title' => 'Ocean Escape']);
        $this->makeOffer(['title' => 'Switched Off', 'is_active' => false]);

        $response = $this->get(route('special-offers'));

        $response->assertOk()
            ->assertSee('Ocean Escape')
            ->assertDontSee('Switched Off')
            ->assertSee('data-offer-view="'.asset('/images/offers/direct-booking-ocean.jpg').'"', false)
            ->assertSee('data-offer-viewer', false);
    }

    public function test_page_shows_empty_message_without_offers(): void
    {
        $this->get(route('special-offers'))
            ->assertOk()
            ->assertSee('There are no special offers right now.')
            ->assertDontSee('data-offer-viewer', false);
    }

    public function test_nav_links_to_special_offers_page(): void
    {
        $this->get(route('special-offers'))->assertSee('href="/special-offers"', false);
    }

    // ---- Welcome popup ----

    public function test_popup_contains_only_offers_marked_for_popup(): void
    {
        $this->makeOffer(['title' => 'In Popup', 'image' => '/images/offers/in-popup.jpg']);
        $this->makeOffer(['title' => 'Page Only', 'image' => '/images/offers/page-only.jpg', 'show_in_popup' => false]);

        $html = $this->get(route('special-offers'))->assertOk()->getContent();

        preg_match('/<dialog[^>]*id="offer-popup".*?<\/dialog>/s', $html, $popup);

        $this->assertNotEmpty($popup, 'Popup dialog not rendered.');
        $this->assertStringContainsString('data-offer-auto-open', $popup[0]);
        $this->assertStringContainsString('in-popup.jpg', $popup[0]);
        $this->assertStringNotContainsString('page-only.jpg', $popup[0]);
    }

    public function test_popup_not_rendered_without_popup_offers(): void
    {
        $this->makeOffer(['show_in_popup' => false]);

        $this->get(route('special-offers'))->assertDontSee('id="offer-popup"', false);
    }

    // ---- Visibility ----

    public function test_visibility_window_and_ordering(): void
    {
        $today = Carbon::now('Asia/Makassar');

        $this->makeOffer(['title' => 'Before', 'display_from' => $today->copy()->addDays(5)]);
        $this->makeOffer(['title' => 'Second', 'sort_order' => 1, 'display_until' => $today->copy()->addDay()]);
        $this->makeOffer(['title' => 'After', 'display_until' => $today->copy()->subDay()]);
        $this->makeOffer(['title' => 'First', 'sort_order' => 0]);

        $this->assertSame(['First', 'Second'], SpecialOffer::visible()->pluck('title')->all());
    }

    // ---- Admin ----

    public function test_guest_cannot_open_admin_special_offers(): void
    {
        $this->get(route('admin.special-offers.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_create_offer_with_poster(): void
    {
        $response = $this->actingAs($this->admin())->post(route('admin.special-offers.store'), [
            'label' => 'Direct Booking',
            'title' => 'New Offer',
            'image' => UploadedFile::fake()->image('poster.jpg', 900, 1600),
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.special-offers.index'));

        $offer = SpecialOffer::firstWhere('title', 'New Offer');
        $this->assertNotNull($offer);
        $this->assertTrue($offer->is_active);
        $this->assertFalse($offer->show_in_popup);
        Storage::disk('public')->assertExists($offer->image);
    }

    public function test_title_and_image_required_on_create(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.special-offers.store'), [])
            ->assertSessionHasErrors(['title', 'image']);
    }

    public function test_admin_can_update_and_delete_offer_and_its_poster(): void
    {
        $admin = $this->admin();
        $offer = $this->makeOffer();

        $this->actingAs($admin)->put(route('admin.special-offers.update', $offer), [
            'title' => 'Renamed',
            'image' => UploadedFile::fake()->image('new.jpg'),
            'show_in_popup' => '1',
        ])->assertRedirect(route('admin.special-offers.index'));

        $offer->refresh();
        $this->assertSame('Renamed', $offer->title);
        $this->assertFalse($offer->is_active);
        Storage::disk('public')->assertExists($offer->image);

        $uploadedPath = $offer->image;

        $this->actingAs($admin)
            ->delete(route('admin.special-offers.destroy', $offer))
            ->assertRedirect(route('admin.special-offers.index'));

        $this->assertModelMissing($offer);
        Storage::disk('public')->assertMissing($uploadedPath);
    }
}
