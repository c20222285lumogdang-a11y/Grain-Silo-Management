<?php

namespace App\Http\Controllers;

use App\Models\GrainDeposit;
use App\Models\Farmer;
use App\Models\GrainType;
use App\Models\SiloBin;
use App\Services\GrainSiloService;
use App\Http\Requests\StoreGrainDepositRequest;
use App\Http\Requests\UpdateGrainDepositRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GrainDepositController extends Controller
{
    protected GrainSiloService $grainSiloService;

    public function __construct(GrainSiloService $grainSiloService)
    {
        $this->grainSiloService = $grainSiloService;
    }

    // DISPLAY ALL GRAIN DEPOSITS
    public function index(): View
    {
        $grainDeposits = GrainDeposit::with([
            'farmer',
            'grainType',
            'siloBin',
            'qualityInspection'
        ])->latest()->get();

        return view('grain-deposits.index', compact('grainDeposits'));
    }

    // SHOW CREATE FORM
    public function create(): View
    {
        $farmers = Farmer::all();
        $grainTypes = GrainType::all();
        $siloBins = SiloBin::all();

        return view('grain-deposits.create', compact(
            'farmers',
            'grainTypes',
            'siloBins'
        ));
    }

    // STORE GRAIN DEPOSIT
    public function store(StoreGrainDepositRequest $request): RedirectResponse
    {
        $this->grainSiloService->createDeposit(
            $request->validated()
        );

        return redirect()
            ->route('grain-deposits.index')
            ->with('success', 'Grain deposit created successfully!');
    }

    // SHOW GRAIN DEPOSIT
    public function show(GrainDeposit $grainDeposit): View
    {
        $grainDeposit->load([
            'farmer',
            'grainType',
            'siloBin',
            'qualityInspection'
        ]);

        return view('grain-deposits.show', compact('grainDeposit'));
    }

    // SHOW EDIT FORM
    public function edit(GrainDeposit $grainDeposit): View
    {
        $farmers = Farmer::all();
        $grainTypes = GrainType::all();
        $siloBins = SiloBin::all();

        return view('grain-deposits.edit', compact(
            'grainDeposit',
            'farmers',
            'grainTypes',
            'siloBins'
        ));
    }

    // UPDATE GRAIN DEPOSIT
    public function update(
        UpdateGrainDepositRequest $request,
        GrainDeposit $grainDeposit
    ): RedirectResponse {
        $this->grainSiloService->updateDeposit(
            $grainDeposit,
            $request->validated()
        );

        return redirect()
            ->route('grain-deposits.index')
            ->with('success', 'Grain deposit updated successfully!');
    }

    // DELETE GRAIN DEPOSIT
    public function destroy(GrainDeposit $grainDeposit): RedirectResponse
    {
        $grainDeposit->delete();

        return redirect()
            ->route('grain-deposits.index')
            ->with('success', 'Grain deposit deleted successfully!');
    }
}
