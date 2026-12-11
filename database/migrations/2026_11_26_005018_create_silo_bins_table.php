<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\GrainType;
use App\Models\SiloBin;
use App\Models\GrainDeposit;
use Illuminate\Http\Request;

class GrainDepositController extends Controller
{
    public function index()
    {
        $grainDeposits = GrainDeposit::with([
            'farmer',
            'grainType',
            'siloBin'
        ])->latest()->paginate(10);

        return view('grain-deposits.index', compact('grainDeposits'));
    }

    public function create()
    {
        $farmers = Farmer::orderBy('farmer_name')->get();

        $grainTypes = GrainType::orderBy('grain_type')->get();

        $siloBins = SiloBin::orderBy('silo_bin_number')->get();

        return view('grain-deposits.create', compact(
            'farmers',
            'grainTypes',
            'siloBins'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'farmer_id' => 'required|exists:farmers,id',
            'grain_type_id' => 'required|exists:grain_types,id',
            'silo_bin_id' => 'required|exists:silo_bins,id',
            'gross_weight_kg' => 'required|numeric|min:0.01',
            'tare_weight_kg' => 'required|numeric|min:0',
            'moisture_percentage' => 'required|numeric|min:0|max:14.5',
        ]);

        if ($validated['tare_weight_kg'] > $validated['gross_weight_kg']) {
            return back()
                ->withInput()
                ->withErrors([
                    'tare_weight_kg' => 'Tare weight cannot exceed gross weight.'
                ]);
        }

        $netWeight = $validated['gross_weight_kg']
            - $validated['tare_weight_kg'];

        GrainDeposit::create([
            'farmer_id' => $validated['farmer_id'],
            'grain_type_id' => $validated['grain_type_id'],
            'silo_bin_id' => $validated['silo_bin_id'],
            'gross_weight_kg' => $validated['gross_weight_kg'],
            'tare_weight_kg' => $validated['tare_weight_kg'],
            'net_weight_kg' => $netWeight,
            'moisture_percentage' => $validated['moisture_percentage'],
        ]);

        return redirect()
            ->route('grain-deposits.index')
            ->with('success', 'Grain deposit created successfully.');
    }

    public function show(GrainDeposit $grainDeposit)
    {
        return view('grain-deposits.show', compact('grainDeposit'));
    }

    public function edit(GrainDeposit $grainDeposit)
    {
        $farmers = Farmer::orderBy('farmer_name')->get();

        $grainTypes = GrainType::orderBy('grain_type')->get();

        $siloBins = SiloBin::orderBy('silo_bin_number')->get();

        return view('grain-deposits.edit', compact(
            'grainDeposit',
            'farmers',
            'grainTypes',
            'siloBins'
        ));
    }

    public function update(Request $request, GrainDeposit $grainDeposit)
    {
        $validated = $request->validate([
            'farmer_id' => 'required|exists:farmers,id',
            'grain_type_id' => 'required|exists:grain_types,id',
            'silo_bin_id' => 'required|exists:silo_bins,id',
            'gross_weight_kg' => 'required|numeric|min:0.01',
            'tare_weight_kg' => 'required|numeric|min:0',
            'moisture_percentage' => 'required|numeric|min:0|max:14.5',
        ]);

        if ($validated['tare_weight_kg'] > $validated['gross_weight_kg']) {
            return back()
                ->withInput()
                ->withErrors([
                    'tare_weight_kg' => 'Tare weight cannot exceed gross weight.'
                ]);
        }

        $validated['net_weight_kg'] =
            $validated['gross_weight_kg'] - $validated['tare_weight_kg'];

        $grainDeposit->update($validated);

        return redirect()
            ->route('grain-deposits.index')
            ->with('success', 'Grain deposit updated successfully.');
    }

    public function destroy(GrainDeposit $grainDeposit)
    {
        $grainDeposit->delete();

        return redirect()
            ->route('grain-deposits.index')
            ->with('success', 'Grain deposit deleted successfully.');
    }
}
