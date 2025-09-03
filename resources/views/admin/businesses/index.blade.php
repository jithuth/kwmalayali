@extends('layouts.admin')

@section('title', 'Business Listings')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Business Listings</h1>
        <a href="{{ route('admin.businesses.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Add New</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 p-3 rounded text-green-700 mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full table-auto bg-white shadow rounded">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2">Title</th>
                <th>Featured</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($businesses as $biz)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $biz->title }}</td>
                    <td>{{ $biz->is_featured ? '⭐ Yes' : 'No' }}</td>
                    <td>{{ ucfirst($biz->status) }}</td>
                    <td class="flex space-x-2">
                        <a href="{{ route('admin.businesses.edit', $biz) }}" class="text-blue-600">Edit</a>
                        <form action="{{ route('admin.businesses.destroy', $biz) }}" method="POST" onsubmit="return confirm('Delete this business?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $businesses->links() }}
    </div>
@endsection
