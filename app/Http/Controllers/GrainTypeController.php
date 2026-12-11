<?php

namespace App\Http\Controllers;

use App\Models\GrainType;
use Illuminate\Http\Request;

class GrainTypeController extends Controller
{
    public function index()
    {
        $grainTypes = GrainType::latest()->paginate(10);

        return view('grain-types.index', compact('grainTypes'));
    }

    public function create()
    {
        return view('grain-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'grain_type' => 'required|string|max:255|unique:grain_types,grain_type',
            'storage_fee_per_ton' => 'required|numeric|min:0',
        ]);

        GrainType::create($validated);

        return redirect()
            ->route('grain-types.index')
            ->with('success', 'Grain type created successfully.');
    }

    public function show(GrainType $grainType)
    {
        return redirect()->route('grain-types.index');
    }

    public function edit(GrainType $grainType)
    {
        return view('grain-types.edit', compact('grainType'));
    }

    public function update(Request $request, GrainType $grainType)
    {
        $validated = $request->validate([
            'grain_type' => 'required|string|max:255|unique:grain_types,grain_type,' . $grainType->id,
            'storage_fee_per_ton' => 'required|numeric|min:0',
        ]);

        $grainType->update($validated);

        return redirect()
            ->route('grain-types.index')
            ->with('success', 'Grain type updated successfully.');
    }

    public function destroy(GrainType $grainType)
    {
        $grainType->delete();

        return redirect()
            ->route('grain-types.index')
            ->with('success', 'Grain type deleted successfully.');
    }
}
