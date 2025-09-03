@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Welcome Admin 🎉</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded shadow">📦 Business Listings</div>
        <div class="bg-white p-6 rounded shadow">📢 Classifieds</div>
        <div class="bg-white p-6 rounded shadow">📰 News</div>
    </div>
@endsection
