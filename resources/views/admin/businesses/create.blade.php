@extends('layouts.admin')

@section('title', 'Add Business')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Add New Business</h1>

    <form method="POST" action="{{ route('admin.businesses.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <x-text-input label="Title" name="title" required />
        <x-textarea label="Description" name="description" />
        <x-text-input label="Address" name="address" />
        <x-text-input label="Phone" name="phone" />
        <x-text-input label="Website" name="website" />
        <x-text-input label="Google Map Link" name="google_map_link" />
        <x-file-input label="Main Image" name="image" />
        <x-toggle label="Featured?" name="is_featured" />
        <x-select label="Status" name="status" :options="['draft' => 'Draft', 'published' => 'Published']" required />

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
    </form>
@endsection