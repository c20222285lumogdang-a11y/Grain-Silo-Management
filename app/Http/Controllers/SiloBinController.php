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
            'silo_bin_number' => 'required|string|max:50|unique:silo_bins,silo_bin_number',
            'location' => 'nullable|string|max:255',
        ]);

        SiloBin::create($validated);

        return redirect()
            ->route('silo-bins.index')
            ->with('success', 'Silo bin created successfully.');
    }

    public function show(SiloBin $siloBin)
    {
        return redirect()->route('silo-bins.index');
    }

    public function edit(SiloBin $siloBin)
    {
        return redirect()->route('silo-bins.index');
    }

    public function update(Request $request, SiloBin $siloBin)
    {
        $validated = $request->validate([
            'silo_bin_number' => 'required|string|max:50|unique:silo_bins,silo_bin_number,' . $siloBin->id,
            'location' => 'nullable|string|max:255',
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
