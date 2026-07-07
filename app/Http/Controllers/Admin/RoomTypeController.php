<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = RoomType::withCount('rooms');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $roomTypes = $query->orderBy('name')->paginate(10)->withQueryString();
        return view('admin.room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('admin.room-types.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'price' => preg_replace('/[^\d]/', '', (string) $request->price),
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        RoomType::create($request->only(['name', 'description', 'price']));

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Kategori kamar berhasil ditambahkan.');
    }

    public function edit(RoomType $roomType)
    {
        return view('admin.room-types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $request->merge([
            'price' => preg_replace('/[^\d]/', '', (string) $request->price),
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $roomType->update($request->only(['name', 'description', 'price']));

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Kategori kamar berhasil diperbarui.');
    }

    public function destroy(RoomType $roomType)
    {
        if ($roomType->rooms()->count() > 0) {
            return back()->with('error', 'Kategori kamar tidak dapat dihapus karena masih memiliki kamar.');
        }

        $roomType->delete();

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Kategori kamar berhasil dihapus.');
    }
}
