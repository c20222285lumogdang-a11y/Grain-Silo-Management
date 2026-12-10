<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateQualityInspectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $inspectionId = $this->route('quality_inspection')
            ?? $this->route('id');

        return [
            'grain_deposit_id' => [
                'required',
                'exists:grain_deposits,id',
                Rule::unique('quality_inspections', 'grain_deposit_id')
                    ->ignore($inspectionId),
            ],

            'moisture_percentage' => 'required|numeric|between:0,100',

            'inspection_date' => 'required|date',

            'remarks' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'grain_deposit_id.required' => 'Please select a grain deposit.',
            'grain_deposit_id.exists' => 'The selected grain deposit does not exist.',
            'grain_deposit_id.unique' => 'This grain deposit has already been inspected.',

            'moisture_percentage.required' => 'Moisture percentage is required.',
            'moisture_percentage.between' => 'Moisture must be between 0 and 100.',

            'inspection_date.required' => 'Inspection date is required.',
            'inspection_date.date' => 'Please enter a valid inspection date.',

            'remarks.max' => 'Remarks cannot exceed 1000 characters.',
        ];
    }
}
