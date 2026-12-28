<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $residents = Resident::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                      ->orWhere('contact_number', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%")
                      ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('residents.index', compact('residents'));
    }

    public function create()
    {
        return view('residents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string'],
            'status' => ['required', 'in:Active,Inactive'],
        ]);

        Resident::create($validated);

        return redirect()
            ->route('residents.index')
            ->with('success', 'Resident record created successfully.');
    }

    public function show(Resident $resident)
    {
        return view('residents.show', compact('resident'));
    }

    public function edit(Resident $resident)
    {
        return view('residents.edit', compact('resident'));
    }

    public function update(Request $request, Resident $resident)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string'],
            'status' => ['required', 'in:Active,Inactive'],
        ]);

        $resident->update($validated);

        return redirect()
            ->route('residents.index')
            ->with('success', 'Resident record updated successfully.');
    }

    public function destroy(Resident $resident)
    {
        $user = auth()->user();

        if (! $user || ($user->role ?? null) !== 'admin') {
            abort(403, 'Only Admin users can delete records.');
        }

        $resident->delete();

        return redirect()
            ->route('residents.index')
            ->with('success', 'Resident record deleted successfully.');
    }
}