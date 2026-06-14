<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BoardObjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'type' => 'string',
            'x' => 'numeric',
            'y' => 'numeric',
            'text' => 'nullable|max:255',
            'width' => 'numeric|min:0.1',
            'height' => 'numeric|min:0.1',
            'rotation' => 'numeric|min:0|max:360.00',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            'path' => 'nullable|array',
            'path.*.x' => 'required_with:path|numeric',
            'path.*.y' => 'required_with:path|numeric',
            'color' => 'nullable|string',
            'stroke_width' => 'nullable|numeric|min:0.1',
        ];
    }
}
