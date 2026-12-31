@extends('layouts.admin')

@section('title', 'Add Special Offer')

@section('content')
    <x-admin.shell active="special-offers">
        <div class="admin-page-header">
            <div>
                <h1 class="admin-heading">Add Special Offer</h1>
            </div>
            <a href="{{ route('admin.special-offers.index') }}" class="admin-btn admin-btn-outline-dark">← Back to Special Offers</a>
        </div>

        <form method="POST" action="{{ route('admin.special-offers.store') }}" enctype="multipart/form-data" class="admin-form admin-form-wide">
            @include('admin.special-offers._form', ['offer' => $offer])
        </form>
    </x-admin.shell>
@endsection
