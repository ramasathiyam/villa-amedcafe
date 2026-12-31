@extends('layouts.admin')

@section('title', 'Edit Special Offer')

@section('content')
    <x-admin.shell active="special-offers">
        <div class="admin-page-header">
            <div>
                <h1 class="admin-heading">Edit Special Offer</h1>
            </div>
            <a href="{{ route('admin.special-offers.index') }}" class="admin-btn admin-btn-outline-dark">← Back to Special Offers</a>
        </div>

        <form method="POST" action="{{ route('admin.special-offers.update', $offer) }}" enctype="multipart/form-data" class="admin-form admin-form-wide">
            @method('PUT')
            @include('admin.special-offers._form', ['offer' => $offer])
        </form>
    </x-admin.shell>
@endsection
