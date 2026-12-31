@extends('layouts.admin')

@section('title', 'Special Offers')

@section('content')
    <x-admin.shell active="special-offers">
        <div class="admin-page-header">
            <div>
                <h1 class="admin-heading">Special Offers</h1>
                <p class="admin-subheading">Manage the offer posters on the Special Offers page and in the welcome popup.</p>
            </div>
            <a href="{{ route('admin.special-offers.create') }}" class="admin-btn admin-btn-solid">+ Add Special Offer</a>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th class="admin-table-col-xs">Poster</th>
                        <th>Title</th>
                        <th class="admin-table-col-md">Display</th>
                        <th class="admin-table-col-sm">Popup</th>
                        <th class="admin-table-col-sm">Status</th>
                        <th class="admin-table-col-sm">Order</th>
                        <th class="admin-table-col-md">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($offers as $offer)
                        @php
                            $display = match (true) {
                                $offer->display_from && $offer->display_until => $offer->display_from->format('j M Y').' – '.$offer->display_until->format('j M Y'),
                                (bool) $offer->display_from => 'From '.$offer->display_from->format('j M Y'),
                                (bool) $offer->display_until => 'Until '.$offer->display_until->format('j M Y'),
                                default => 'Always',
                            };
                            $status = $offer->status();
                            $statusBadgeClass = match ($status) {
                                'Active' => 'admin-badge-success',
                                'Scheduled' => 'admin-badge-accent',
                                default => 'admin-badge-muted',
                            };
                        @endphp
                        <tr>
                            <td>
                                <img src="{{ \App\Support\CmsImage::url($offer->image) }}" alt="{{ $offer->title }}" class="admin-table-thumb">
                            </td>
                            <td class="admin-table-name-cell">
                                <span class="admin-table-name">{{ $offer->title }}</span>
                                @if ($offer->label)
                                    <span class="admin-table-subtext">{{ $offer->label }}</span>
                                @endif
                            </td>
                            <td class="admin-table-center">{{ $display }}</td>
                            <td class="admin-table-center">
                                <span class="admin-badge {{ $offer->show_in_popup ? 'admin-badge-success' : 'admin-badge-muted' }}">{{ $offer->show_in_popup ? 'Yes' : 'No' }}</span>
                            </td>
                            <td class="admin-table-center">
                                <span class="admin-badge {{ $statusBadgeClass }}">{{ $status }}</span>
                            </td>
                            <td class="admin-table-center">{{ $offer->sort_order }}</td>
                            <td class="admin-table-col-md admin-table-center">
                                <div class="admin-table-actions">
                                    <a href="{{ route('admin.special-offers.edit', $offer) }}" class="admin-btn admin-btn-outline-dark admin-btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.special-offers.destroy', $offer) }}" onsubmit="return confirm('Delete this special offer?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="admin-empty">
                                No special offers yet.<br>
                                <a href="{{ route('admin.special-offers.create') }}" class="admin-btn admin-btn-solid admin-empty-cta">+ Add Special Offer</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-admin.shell>
@endsection
