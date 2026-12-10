<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use Illuminate\Http\Request;

class FarmerController extends Controller
{
    // Display all farmers
    public function index()
    {
        $farmers = Farmer::latest()->get();

        return view('farmers.index', compact('farmers'));
    }

    // Show add farmer form
    public function create()
    {
        return view('farmers.create');
    }

    // Save new farmer
    public function store(Request $request)
    {
        $validated = $request->validate([
            'farmer_name' => 'required|string|max:255',
            'farmer_coop_id' => 'required|string|max:100|unique:farmers,farmer_coop_id',
        ]);

        $validated['farmer_coop_id'] = strtoupper(trim($validated['farmer_coop_id']));

        Farmer::create($validated);

        return redirect()->route('farmers.index')
            ->with('success', 'Farmer added successfully!');
    }

    // View one farmer
    public function show(Farmer $farmer)
    {
        return view('farmers.show', compact('farmer'));
    }

    // Show edit form
    public function edit(Farmer $farmer)
    {
        return view('farmers.edit', compact('farmer'));
    }

    // Update farmer
    public function update(Request $request, Farmer $farmer)
    {
        $validated = $request->validate([
            'farmer_name' => 'required|string|max:255',
            'farmer_coop_id' => 'required|string|max:100|unique:farmers,farmer_coop_id,' . $farmer->id,
        ]);

        $validated['farmer_coop_id'] = strtoupper(trim($validated['farmer_coop_id']));

        $farmer->update($validated);

        return redirect()->route('farmers.index')
            ->with('success', 'Farmer updated successfully!');
    }

    // Delete farmer
    public function destroy(Farmer $farmer)
    {
        if ($farmer->grainDeposits()->exists()) {
            return redirect()->route('farmers.index')
                ->with('error', 'Cannot delete farmer with existing grain deposits.');
        }

        $farmer->delete();

        return redirect()->route('farmers.index')
            ->with('success', 'Farmer deleted successfully!');
    }
}
