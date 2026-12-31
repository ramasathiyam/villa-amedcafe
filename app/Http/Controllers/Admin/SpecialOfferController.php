<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SpecialOffer;
use App\Support\CmsImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SpecialOfferController extends Controller
{
    public function index(): View
    {
        $offers = SpecialOffer::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.special-offers.index', ['offers' => $offers]);
    }

    public function create(): View
    {
        return view('admin.special-offers.create', ['offer' => new SpecialOffer]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateOffer($request);

        $data['image'] = $request->file('image')->store('special-offers', 'public');
        $data['is_active'] = $request->boolean('is_active');
        $data['show_in_popup'] = $request->boolean('show_in_popup');
        $data['sort_order'] ??= 0;

        $offer = SpecialOffer::create($data);

        return redirect()
            ->route('admin.special-offers.index')
            ->with('status', "Special offer \"{$offer->title}\" created.");
    }

    public function edit(SpecialOffer $specialOffer): View
    {
        return view('admin.special-offers.edit', ['offer' => $specialOffer]);
    }

    public function update(Request $request, SpecialOffer $specialOffer): RedirectResponse
    {
        $data = $this->validateOffer($request, $specialOffer);

        if ($request->hasFile('image')) {
            $newPath = $request->file('image')->store('special-offers', 'public');
            CmsImage::deleteIfManaged($specialOffer->image);
            $data['image'] = $newPath;
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['show_in_popup'] = $request->boolean('show_in_popup');
        $data['sort_order'] ??= 0;

        $specialOffer->update($data);

        return redirect()
            ->route('admin.special-offers.index')
            ->with('status', "Special offer \"{$specialOffer->title}\" updated.");
    }

    public function destroy(SpecialOffer $specialOffer): RedirectResponse
    {
        $title = $specialOffer->title;

        CmsImage::deleteIfManaged($specialOffer->image);
        $specialOffer->delete();

        return redirect()
            ->route('admin.special-offers.index')
            ->with('status', "Special offer \"{$title}\" deleted.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateOffer(Request $request, ?SpecialOffer $offer = null): array
    {
        return $request->validate([
            'label' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'image' => [$offer ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'display_from' => ['nullable', 'date'],
            'display_until' => ['nullable', 'date', 'after_or_equal:display_from'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
