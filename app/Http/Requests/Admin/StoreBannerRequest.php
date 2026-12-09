<?php

namespace App\Http\Requests\Admin;

use App\Helper\ConstHelper;
use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:'.ConstHelper::MAX_IMAGE_UPLOAD_KB],
            'button_text' => ['nullable', 'string', 'max:255'],
            'button_url' => ['nullable', 'url', 'max:255'],
            'order_number' => ['nullable', 'integer', 'min:0'],
            'is_shown' => ['required', 'boolean'],
        ];
    }
}
