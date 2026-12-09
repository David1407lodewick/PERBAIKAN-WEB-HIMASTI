<?php

namespace App\Http\Requests\Admin;

use App\Helper\ConstHelper;
use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:'.ConstHelper::MAX_IMAGE_UPLOAD_KB],
            'url' => ['required', 'url', 'max:255'],
            'order_number' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
