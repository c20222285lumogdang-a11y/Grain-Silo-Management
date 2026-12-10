<?php

namespace App\Services;

use App\Models\GrainDeposit;
use App\Models\QualityInspection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class GrainSiloService
{
    // CREATE GRAIN DEPOSIT
    public function createDeposit(array $data): GrainDeposit
    {
        return DB::transaction(function () use ($data) {

            // Convert weights into numbers
            $grossWeight = (float) $data['gross_weight_kg'];
            $tareWeight = (float) $data['tare_weight_kg'];

            // Validate weights
            if ($grossWeight <= 0) {
                throw new InvalidArgumentException(
                    'Gross weight must be greater than zero.'
                );
            }

            if ($tareWeight < 0) {
                throw new InvalidArgumentException(
                    'Tare weight cannot be negative.'
                );
            }

            // Calculate net weight
            $netWeight = $grossWeight - $tareWeight;

            if ($netWeight <= 0) {
                throw new InvalidArgumentException(
                    'Net weight must be greater than zero.'
                );
            }

            // Calculate storage cost
            $fee = (float) $data['storage_fee_per_ton'];

            if ($fee < 0) {
                throw new InvalidArgumentException(
                    'Storage fee cannot be negative.'
                );
            }

            $totalCost = ($netWeight / 1000) * $fee;

            // Store calculated values
            $data['gross_weight_kg'] = $grossWeight;
            $data['tare_weight_kg'] = $tareWeight;
            $data['net_weight_kg'] = $netWeight;
            $data['total_storage_cost'] = $totalCost;

            return GrainDeposit::create($data);
        });
    }

    // UPDATE GRAIN DEPOSIT
    public function updateDeposit(
        GrainDeposit $grainDeposit,
        array $data
    ): GrainDeposit {

        return DB::transaction(function () use ($grainDeposit, $data) {

            $grossWeight = (float) (
                $data['gross_weight_kg']
                ?? $grainDeposit->gross_weight_kg
            );

            $tareWeight = (float) (
                $data['tare_weight_kg']
                ?? $grainDeposit->tare_weight_kg
            );

            $fee = (float) (
                $data['storage_fee_per_ton']
                ?? $grainDeposit->storage_fee_per_ton
            );

            if ($grossWeight <= 0 || $tareWeight < 0 || $fee < 0) {
                throw new InvalidArgumentException(
                    'Invalid weight or storage fee.'
                );
            }

            $netWeight = $grossWeight - $tareWeight;

            if ($netWeight <= 0) {
                throw new InvalidArgumentException(
                    'Net weight must be greater than zero.'
                );
            }

            $data['net_weight_kg'] = $netWeight;
            $data['total_storage_cost'] = ($netWeight / 1000) * $fee;

            $grainDeposit->update($data);

            return $grainDeposit;
        });
    }

    // CREATE QUALITY INSPECTION
    public function createInspection(array $data): QualityInspection
    {
        return DB::transaction(function () use ($data) {

            $moisture = (float) $data['moisture_percentage'];

            if ($moisture < 0 || $moisture > 100) {
                throw new InvalidArgumentException(
                    'Moisture must be between 0 and 100.'
                );
            }

            // Business rule: maximum moisture is 14.5%
            $data['status'] = $moisture > 14.5
                ? 'rejected'
                : 'accepted';

            return QualityInspection::create($data);
        });
    }

    // UPDATE QUALITY INSPECTION
    public function updateInspection(
        QualityInspection $qualityInspection,
        array $data
    ): QualityInspection {

        return DB::transaction(function () use (
            $qualityInspection,
            $data
        ) {

            $moisture = (float) (
                $data['moisture_percentage']
                ?? $qualityInspection->moisture_percentage
            );

            if ($moisture < 0 || $moisture > 100) {
                throw new InvalidArgumentException(
                    'Moisture must be between 0 and 100.'
                );
            }

            // Automatically determine inspection status
            $data['status'] = $moisture > 14.5
                ? 'rejected'
                : 'accepted';

            $qualityInspection->update($data);

            return $qualityInspection;
        });
    }
}
