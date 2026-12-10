<?php

namespace App\Http\Controllers;

use App\Models\QualityInspection;
use App\Models\GrainDeposit;
use App\Http\Requests\StoreQualityInspectionRequest;
use App\Http\Requests\UpdateQualityInspectionRequest;
use App\Services\GrainSiloService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QualityInspectionController extends Controller
{
    public function __construct(
        protected GrainSiloService $grainSiloService
    ) {}

    // Display all quality inspections
    public function index(): View
    {
        $inspections = QualityInspection::with([
            'grainDeposit.farmer',
            'grainDeposit.grainType'
        ])->latest()->paginate(10);

        return view('quality-inspections.index', compact('inspections'));
    }

    // Show the create form
    public function create(): View
    {
        $deposits = GrainDeposit::with([
            'farmer',
            'grainType',
            'siloBin'
        ])->get();

        return view('quality-inspections.create', compact('deposits'));
    }

    // Store a new quality inspection
    public function store(
        StoreQualityInspectionRequest $request
    ): RedirectResponse {
        $this->grainSiloService->createInspection(
            $request->validated()
        );

        return redirect()
            ->route('quality-inspections.index')
            ->with('success', 'Quality inspection created successfully.');
    }

    // Show one quality inspection
    public function show(
        QualityInspection $qualityInspection
    ): View {
        $qualityInspection->load([
            'grainDeposit.farmer',
            'grainDeposit.grainType'
        ]);

        return view('quality-inspections.show', compact('qualityInspection'));
    }

    // Show the edit form
    public function edit(
        QualityInspection $qualityInspection
    ): View {
        $deposits = GrainDeposit::with([
            'farmer',
            'grainType',
            'siloBin'
        ])->get();

        return view('quality-inspections.edit', compact(
            'qualityInspection',
            'deposits'
        ));
    }

    // Update a quality inspection
    public function update(
        UpdateQualityInspectionRequest $request,
        QualityInspection $qualityInspection
    ): RedirectResponse {
        $this->grainSiloService->updateInspection(
            $qualityInspection,
            $request->validated()
        );

        return redirect()
            ->route('quality-inspections.index')
            ->with('success', 'Quality inspection updated successfully.');
    }

    // Delete a quality inspection
    public function destroy(
        QualityInspection $qualityInspection
    ): RedirectResponse {
        $qualityInspection->delete();

        return redirect()
            ->route('quality-inspections.index')
            ->with('success', 'Quality inspection deleted successfully.');
    }
}
