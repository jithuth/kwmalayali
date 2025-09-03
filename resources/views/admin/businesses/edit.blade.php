@extends('layouts.admin')

@section('title', 'Edit Business')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit Business</h1>

    <form method="POST" action="{{ route('admin.businesses.update', $business) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <x-text-input label="Title" name="title" value="{{ $business->title }}" required />
        <x-textarea label="Description" name="description">{{ $business->description }}</x-textarea>
        <x-text-input label="Address" name="address" value="{{ $business->address }}" />
        <x-text-input label="Phone" name="phone" value="{{ $business->phone }}" />
        <x-text-input label="Website" name="website" value="{{ $business->website }}" />
        <x-text-input label="Google Map Link" name="google_map_link" value="{{ $business->google_map_link }}" />
        <x-file-input label="Main Image" name="image" />
        @if ($business->image)
            <img src="{{ asset('storage/' . $business->image) }}" class="h-20 mt-2">
        @endif
        <x-toggle label="Featured?" name="is_featured" :checked="$business->is_featured" />
        <x-select label="Status" name="status" :options="['draft' => 'Draft', 'published' => 'Published']" :selected="$business->status" required />

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    </form>
@endsection