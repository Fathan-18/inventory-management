<?php

namespace App\Http\Requests\Report;

use Illuminate\Foundation\Http\FormRequest;

class InventoryReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => 'nullable|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,id',
            'inventory_status_id' => 'nullable|integer|exists:inventory_statuses,id',
            'department_id' => 'nullable|integer|exists:departments,id',
            'assignment_status' => 'nullable|string|in:assigned,unassigned',
            'purchase_date_start' => 'nullable|date',
            'purchase_date_end' => 'nullable|date|after_or_equal:purchase_date_start',
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }
}
