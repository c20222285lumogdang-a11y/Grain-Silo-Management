<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGrainDepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'farmer_id' => 'required|exists:farmers,id',
            'grain_type_id' => 'required|exists:grain_types,id',
            'silo_bin_id' => 'required|exists:silo_bins,id',

            'gross_weight_kg' => 'required|numeric|gt:0',
            'tare_weight_kg' => 'required|numeric|gte:0|lt:gross_weight_kg',

            'storage_fee_per_ton' => 'required|numeric|gte:0',
        ];
    }

    public function messages(): array
    {
        return [
            'farmer_id.required' => 'Please select a farmer.',
            'farmer_id.exists' => 'The selected farmer does not exist.',

            'grain_type_id.required' => 'Please select a grain type.',
            'grain_type_id.exists' => 'The selected grain type does not exist.',

            'silo_bin_id.required' => 'Please select a silo bin.',
            'silo_bin_id.exists' => 'The selected silo bin does not exist.',

            'gross_weight_kg.required' => 'Gross weight is required.',
            'gross_weight_kg.gt' => 'Gross weight must be greater than zero.',

            'tare_weight_kg.required' => 'Tare weight is required.',
            'tare_weight_kg.lt' => 'Tare weight must be less than gross weight.',

            'storage_fee_per_ton.required' => 'Storage fee is required.',
            'storage_fee_per_ton.gte' => 'Storage fee cannot be negative.',
        ];
    }
}
