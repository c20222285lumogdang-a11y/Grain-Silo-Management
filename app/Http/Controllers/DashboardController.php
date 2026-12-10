<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\GrainDeposit;
use App\Models\QualityInspection;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFarmers = Farmer::count();
        $totalDeposits = GrainDeposit::count();
        $totalInspections = QualityInspection::count();

        return view('dashboard', compact(
            'totalFarmers',
            'totalDeposits',
            'totalInspections'
        ));
    }
}
