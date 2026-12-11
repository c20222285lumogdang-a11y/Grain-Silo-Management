<?php

namespace App\Http\Controllers;

use App\Models\SiloBin;
use Illuminate\Http\Request;

class SiloBinController extends Controller
{
    public function index()
    {
        $siloBins = SiloBin::latest()->paginate(10);

        return view('silo-bins.index', compact('siloBins'));
    }

    public function create()
    {
        return view('silo-bins.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bin_number' => 'required|string|max:50|unique:silo_bins,bin_number',
            'capacity_tons' => 'required|numeric|min:0',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        SiloBin::create($validated);

        return redirect()
            ->route('silo-bins.index')
            ->with('success', 'Silo bin created successfully.');
    }

    public function show(SiloBin $siloBin)
    {
        return view('silo-bins.show', compact('siloBin'));
    }

    public function edit(SiloBin $siloBin)
    {
        return view('silo-bins.edit', compact('siloBin'));
    }

    public function update(Request $request, SiloBin $siloBin)
    {
        $validated = $request->validate([
            'bin_number' => 'required|string|max:50|unique:silo_bins,bin_number,' . $siloBin->id,
            'capacity_tons' => 'required|numeric|min:0',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        $siloBin->update($validated);

        return redirect()
            ->route('silo-bins.index')
            ->with('success', 'Silo bin updated successfully.');
    }

    public function destroy(SiloBin $siloBin)
    {
        $siloBin->delete();

        return redirect()
            ->route('silo-bins.index')
            ->with('success', 'Silo bin deleted successfully.');
    }
}
