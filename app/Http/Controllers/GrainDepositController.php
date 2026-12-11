<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\GrainType;
use App\Models\SiloBin;
use App\Models\GrainDeposit;
use Illuminate\Http\Request;

class GrainDepositController extends Controller
{
    // Display all grain deposits
    public function index()
    {
        $grainDeposits = GrainDeposit::with([
            'farmer',
            'grainType',
            'siloBin'
        ])->latest()->paginate(10);

        return view('grain-deposits.index', compact('grainDeposits'));
    }

    // Show Add Grain Deposit form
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

    // Save new grain deposit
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

        // Calculate net weight
        $netWeight = $validated['gross_weight_kg']
            - $validated['tare_weight_kg'];

        // Get storage fee from selected grain type
        $grainType = GrainType::findOrFail(
            $validated['grain_type_id']
        );

        $storageFee = $grainType->storage_fee_per_ton;

        // Calculate total storage cost using net tons
        $totalStorageCost = ($netWeight / 1000) * $storageFee;

        // Create grain deposit
        GrainDeposit::create([
            'farmer_id' => $validated['farmer_id'],
            'grain_type_id' => $validated['grain_type_id'],
            'silo_bin_id' => $validated['silo_bin_id'],
            'gross_weight_kg' => $validated['gross_weight_kg'],
            'tare_weight_kg' => $validated['tare_weight_kg'],
            'net_weight_kg' => $netWeight,
            'moisture_percentage' => $validated['moisture_percentage'],
            'storage_fee_per_ton' => $storageFee,
            'total_storage_cost' => $totalStorageCost,
        ]);

        return redirect()
            ->route('grain-deposits.index')
            ->with('success', 'Grain deposit created successfully.');
    }

    // Display one grain deposit
    public function show(GrainDeposit $grainDeposit)
    {
        return view('grain-deposits.show', compact('grainDeposit'));
    }

    // Show Edit Grain Deposit form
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

    // Update existing grain deposit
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

        // Calculate net weight
        $netWeight = $validated['gross_weight_kg']
            - $validated['tare_weight_kg'];

        // Get updated storage fee
        $grainType = GrainType::findOrFail(
            $validated['grain_type_id']
        );

        $storageFee = $grainType->storage_fee_per_ton;

        // Calculate updated storage cost
        $totalStorageCost = ($netWeight / 1000) * $storageFee;

        // Update grain deposit
        $grainDeposit->update([
            'farmer_id' => $validated['farmer_id'],
            'grain_type_id' => $validated['grain_type_id'],
            'silo_bin_id' => $validated['silo_bin_id'],
            'gross_weight_kg' => $validated['gross_weight_kg'],
            'tare_weight_kg' => $validated['tare_weight_kg'],
            'net_weight_kg' => $netWeight,
            'moisture_percentage' => $validated['moisture_percentage'],
            'storage_fee_per_ton' => $storageFee,
            'total_storage_cost' => $totalStorageCost,
        ]);

        return redirect()
            ->route('grain-deposits.index')
            ->with('success', 'Grain deposit updated successfully.');
    }

    // Delete grain deposit
    public function destroy(GrainDeposit $grainDeposit)
    {
        $grainDeposit->delete();

        return redirect()
            ->route('grain-deposits.index')
            ->with('success', 'Grain deposit deleted successfully.');
    }
}
