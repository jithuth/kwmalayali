<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

#[Middleware(['auth', IsAdmin::class])]
class BusinessController extends Controller
{
    public function index()
    {
        $businesses = Business::latest()->paginate(10);
        return view('admin.businesses.index', compact('businesses'));
    }

    public function create()
    {
        return view('admin.businesses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'address' => 'nullable',
            'phone' => 'nullable',
            'website' => 'nullable',
            'google_map_link' => 'nullable',
            'is_featured' => 'boolean',
            'status' => 'required|in:draft,published',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('businesses', 'public');
        }

        Business::create($data);

        return redirect()->route('admin.businesses.index')->with('success', 'Business created successfully.');
    }

    public function edit(Business $business)
    {
        return view('admin.businesses.edit', compact('business'));
    }

    public function update(Request $request, Business $business)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'address' => 'nullable',
            'phone' => 'nullable',
            'website' => 'nullable',
            'google_map_link' => 'nullable',
            'is_featured' => 'boolean',
            'status' => 'required|in:draft,published',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($business->image) {
                Storage::disk('public')->delete($business->image);
            }
            $data['image'] = $request->file('image')->store('businesses', 'public');
        }

        $business->update($data);

        return redirect()->route('admin.businesses.index')->with('success', 'Business updated successfully.');
    }

    public function destroy(Business $business)
    {
        if ($business->image) {
            Storage::disk('public')->delete($business->image);
        }
        $business->delete();
        return redirect()->route('admin.businesses.index')->with('success', 'Business deleted.');
    }
}
