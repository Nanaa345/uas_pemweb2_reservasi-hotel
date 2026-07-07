<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $query = Guest::withCount('bookings');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $guests = $query->orderBy('name')->paginate(10)->withQueryString();
        return view('admin.guests.index', compact('guests'));
    }

    public function create()
    {
        return view('admin.guests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|max:20|unique:guests,nik',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:guests,email',
            'address' => 'nullable|string',
        ]);

        Guest::create($request->only(['nik', 'name', 'phone', 'email', 'address']));

        return redirect()->route('admin.guests.index')
            ->with('success', 'Data tamu berhasil ditambahkan.');
    }

    public function edit(Guest $guest)
    {
        return view('admin.guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $request->validate([
            'nik' => 'required|string|max:20|unique:guests,nik,' . $guest->id,
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255|unique:guests,email,' . $guest->id,
            'address' => 'nullable|string',
        ]);

        $guest->update($request->only(['nik', 'name', 'phone', 'email', 'address']));

        return redirect()->route('admin.guests.index')
            ->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Guest $guest)
    {
        if ($guest->bookings()->count() > 0) {
            return back()->with('error', 'Tamu tidak dapat dihapus karena memiliki riwayat booking.');
        }

        $guest->delete();

        return redirect()->route('admin.guests.index')
            ->with('success', 'Data tamu berhasil dihapus.');
    }
}
