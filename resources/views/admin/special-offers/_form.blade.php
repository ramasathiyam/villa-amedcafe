@csrf

<h2 class="admin-subheading-strong">Content</h2>

<div class="admin-field">
    <label class="admin-label" for="label">Label</label>
    <input id="label" class="admin-input" type="text" name="label" value="{{ old('label', $offer->label) }}">
    <p class="admin-hint">Optional. Small tag shown on the card, e.g. "Direct Booking".</p>
    @error('label') <p class="admin-field-error">{{ $message }}</p> @enderror
</div>

<div class="admin-field">
    <label class="admin-label" for="title">Title</label>
    <input id="title" class="admin-input" type="text" name="title" value="{{ old('title', $offer->title) }}" required>
    @error('title') <p class="admin-field-error">{{ $message }}</p> @enderror
</div>

<div class="admin-field">
    <label class="admin-label" for="description">Short Description</label>
    <input id="description" class="admin-input" type="text" name="description" maxlength="255" value="{{ old('description', $offer->description) }}">
    <p class="admin-hint">Optional. One line shown under the title on the card.</p>
    @error('description') <p class="admin-field-error">{{ $message }}</p> @enderror
</div>

<h2 class="admin-subheading-strong">Poster</h2>

<div class="admin-field">
    <label class="admin-label" for="image">Offer Poster @if(!$offer->exists) (required) @endif</label>

    @if ($offer->exists && $offer->image)
        <div class="admin-image-preview">
            <img src="{{ \App\Support\CmsImage::url($offer->image) }}" alt="{{ $offer->title }}">
        </div>
    @endif

    <input id="image" class="admin-input" type="file" name="image" accept="image/*">
    <p class="admin-hint">The full poster (a tall 9:16 story image works best). The card crops it to landscape; clicking it shows the whole poster. JPG, PNG, or WebP. Max 4MB. @if($offer->exists) Leave empty to keep the current poster. @endif</p>
    @error('image') <p class="admin-field-error">{{ $message }}</p> @enderror
</div>

<h2 class="admin-subheading-strong">Display</h2>

<div class="admin-form-row">
    <div class="admin-field">
        <label class="admin-label" for="display_from">Show From</label>
        <input id="display_from" class="admin-input" type="date" name="display_from" value="{{ old('display_from', optional($offer->display_from)->toDateString()) }}">
        <p class="admin-hint">Optional. Leave empty to show with no start limit.</p>
        @error('display_from') <p class="admin-field-error">{{ $message }}</p> @enderror
    </div>
    <div class="admin-field">
        <label class="admin-label" for="display_until">Show Until</label>
        <input id="display_until" class="admin-input" type="date" name="display_until" value="{{ old('display_until', optional($offer->display_until)->toDateString()) }}">
        <p class="admin-hint">Optional. Leave empty to show with no end limit.</p>
        @error('display_until') <p class="admin-field-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="admin-form-row">
    <div class="admin-checkbox-row">
        <label class="admin-checkbox">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $offer->exists ? $offer->is_active : true))>
            Active
        </label>
        <label class="admin-checkbox">
            <input type="checkbox" name="show_in_popup" value="1" @checked(old('show_in_popup', $offer->exists ? $offer->show_in_popup : true))>
            Show in welcome popup
        </label>
    </div>
    <div class="admin-field">
        <label class="admin-label" for="sort_order">Order</label>
        <input id="sort_order" class="admin-input" type="number" min="0" name="sort_order" value="{{ old('sort_order', $offer->sort_order ?? 0) }}">
        @error('sort_order') <p class="admin-field-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="admin-form-actions">
    <button type="submit" class="admin-btn admin-btn-solid">{{ $offer->exists ? 'Save Changes' : 'Create Special Offer' }}</button>
    <a href="{{ route('admin.special-offers.index') }}" class="admin-btn admin-btn-outline-dark">Cancel</a>
</div>
