<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInventoryStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'sometimes', 
                'required', 
                'string', 
                'max:255', 
                Rule::unique('inventory_statuses', 'name')->ignore($this->route('inventory_status'))
            ],
        ];
    }
}
