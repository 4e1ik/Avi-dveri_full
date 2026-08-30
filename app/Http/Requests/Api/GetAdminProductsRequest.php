<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetAdminProductsRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category'  =>  ['required', 'string', Rule::in(['door', 'fitting'])],
            'type' =>       ['nullable', 'string', Rule::in(['entrance', 'interior'])],

        ];
    }
}
